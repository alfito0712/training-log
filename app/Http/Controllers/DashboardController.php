<?php

namespace App\Http\Controllers;

use App\Models\Training;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\WeightTraining;

class DashboardController extends Controller
{
    public function index()
    {
        // ID user yang sedang login
        $userId = Auth::id();

        // ======================================
        // WEEK RANGE
        // ======================================

        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        // ======================================
        // THIS WEEK TRAININGS
        // ======================================

        $weeklyTrainings = Training::where('user_id', $userId)
            ->whereBetween('training_date', [
                $startOfWeek->toDateString(),
                $endOfWeek->toDateString()
            ])
            ->get();

        // Statistik minggu ini
        $weeklyDistance = $weeklyTrainings->sum('distance');
        $weeklyRuns = $weeklyTrainings->count();
        $weeklyDuration = $weeklyTrainings->sum('duration');
        $weeklyCalories = $weeklyTrainings->sum('calories');

        // ======================================
        // WEEKLY MILEAGE GOAL
        // ======================================

        $weeklyGoal = Auth::user()->weekly_goal_km ?? 30;

        $weeklyGoalProgress = $weeklyGoal > 0
            ? min(($weeklyDistance / $weeklyGoal) * 100, 100)
            : 0;

        $weeklyGoalRemaining = max(
            $weeklyGoal - $weeklyDistance,
            0
        );


        // ======================================
        // AVERAGE PACE
        // ======================================

        if ($weeklyDistance > 0) {

            $averagePace = $weeklyDuration / $weeklyDistance;

            $paceMinutes = floor($averagePace);
            $paceSeconds = round(
                ($averagePace - $paceMinutes) * 60
            );

            if ($paceSeconds == 60) {
                $paceMinutes++;
                $paceSeconds = 0;
            }

            $averagePaceFormatted = sprintf(
                '%d:%02d',
                $paceMinutes,
                $paceSeconds
            );

        } else {
            $averagePaceFormatted = '0:00';
        }

        // ======================================
        // WEEKLY CHART
        // ======================================

        $weeklyChart = [];

        for ($i = 0; $i < 7; $i++) {

            $date = $startOfWeek->copy()->addDays($i);

            $distance = $weeklyTrainings
                ->filter(function ($training) use ($date) {
                    return Carbon::parse($training->training_date)
                        ->isSameDay($date);
                })
                ->sum('distance');

            $weeklyChart[] = [
                'day' => $date->format('D'),
                'distance' => $distance,
            ];
        }

        // ======================================
        // RECENT TRAININGS
        // ======================================

        $recentTrainings = Training::where('user_id', $userId)
            ->orderBy('training_date', 'desc')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        // ======================================
        // ALL-TIME STATISTICS
        // ======================================

        $allTrainings = Training::where('user_id', $userId)
            ->get();

        $totalDistance = $allTrainings->sum('distance');
        $totalSessions = $allTrainings->count();
        $longestRun = $allTrainings->max('distance') ?? 0;

// ======================================
// WEIGHT TRAINING STATISTICS
// ======================================

$allWeightTrainings = Auth::user()
    ->weightTrainings()
    ->with('exercises')
    ->get();

// Total sesi Weight Training
$totalWeightSessions = $allWeightTrainings->count();

// Total exercises
$totalWeightExercises = $allWeightTrainings->sum(function ($training) {
    return $training->exercises->count();
});

// Total sets
$totalWeightSets = $allWeightTrainings->sum(function ($training) {
    return $training->exercises->sum('sets');
});

// Total training volume
$totalWeightVolume = $allWeightTrainings->sum(function ($training) {
    return $training->exercises->sum(function ($exercise) {
        return $exercise->sets
            * $exercise->reps
            * $exercise->weight_kg;
    });
});
        // ======================================
        // BEST PACE
        // ======================================

        $bestPaceTraining = $allTrainings
            ->filter(function ($training) {
                return $training->distance > 0
                    && $training->duration > 0
                    && $training->pace > 0;
            })
            ->sortBy('pace')
            ->first();

        if ($bestPaceTraining) {

            $bestPaceSeconds = (int) $bestPaceTraining->pace;

            $bestPaceMinutes = intdiv(
                $bestPaceSeconds,
                60
            );

            $bestPaceRemainingSeconds = $bestPaceSeconds % 60;

            $bestPaceFormatted = sprintf(
                '%d:%02d',
                $bestPaceMinutes,
                $bestPaceRemainingSeconds
            );

        } else {
            $bestPaceFormatted = '0:00';
        }

        // ======================================
        // PREVIOUS WEEK STATISTICS
        // ======================================

        $previousWeekStart = $startOfWeek->copy()->subWeek();
        $previousWeekEnd = $endOfWeek->copy()->subWeek();

        $previousWeekTrainings = Training::where('user_id', $userId)
            ->whereBetween('training_date', [
                $previousWeekStart->toDateString(),
                $previousWeekEnd->toDateString()
            ])
            ->get();

        $previousWeekDistance = $previousWeekTrainings
            ->sum('distance');

        // ======================================
        // WEEKLY PROGRESS
        // ======================================

        if ($previousWeekDistance > 0) {

            $weeklyProgress = (
                ($weeklyDistance - $previousWeekDistance)
                / $previousWeekDistance
            ) * 100;

            if ($weeklyDistance > $previousWeekDistance) {
                $weeklyProgressStatus = 'Increased';
            } elseif ($weeklyDistance < $previousWeekDistance) {
                $weeklyProgressStatus = 'Decreased';
            } else {
                $weeklyProgressStatus = 'Stable';
            }

        } else {

            $weeklyProgress = null;

            if ($weeklyDistance > 0) {
                $weeklyProgressStatus = 'New Activity';
            } else {
                $weeklyProgressStatus = 'Stable';
            }
        }

        // ======================================
        // RETURN DASHBOARD
        // ======================================

        return view('dashboard', compact(
            'weeklyDistance',
            'weeklyRuns',
            'weeklyDuration',
            'weeklyCalories',
            'averagePaceFormatted',
            'weeklyChart',
            'recentTrainings',
            'totalDistance',
            'totalSessions',
            'longestRun',
            'bestPaceFormatted',
            'bestPaceTraining',
            'previousWeekDistance',
            'weeklyProgress',
            'weeklyProgressStatus',
            'weeklyGoal',
            'weeklyGoalProgress',
            'weeklyGoalRemaining',
            'totalWeightSessions',
            'totalWeightExercises',
            'totalWeightSets',
            'totalWeightVolume'
        ));
    }

    // ======================================
    // UPDATE WEEKLY GOAL
    // ======================================

    public function updateWeeklyGoal(Request $request)
    {
        // Validasi target mingguan
        $validated = $request->validate([
            'weekly_goal_km' => 'required|numeric|min:1|max:500',
        ]);

        // Ambil user yang sedang login
        $user = Auth::user();

        // Simpan target mingguan
        $user->weekly_goal_km = $validated['weekly_goal_km'];
        $user->save();

        // Kembali ke dashboard
        return redirect()->route('dashboard')
            ->with('success', 'Weekly mileage goal berhasil diperbarui!');
    }
}
