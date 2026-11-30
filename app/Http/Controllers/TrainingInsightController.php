<?php

namespace App\Http\Controllers;

use App\Models\Training;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TrainingInsightController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // =========================================
        // ALL TRAININGS
        // =========================================

        $trainings = Training::where('user_id', $userId)
            ->orderBy('training_date', 'desc')
            ->get();

        // =========================================
        // TOTAL STATISTICS
        // =========================================

        $totalDistance = $trainings->sum('distance');
        $totalRuns = $trainings->count();
        $totalDuration = $trainings->sum('duration');
        $totalCalories = $trainings->sum('calories');

        $longestRun = $trainings->max('distance') ?? 0;

        // =========================================
        // AVERAGE PACE
        // =========================================

        if ($totalDistance > 0) {
            $averagePaceSeconds = round(
                ($totalDuration * 60) / $totalDistance
            );
        } else {
            $averagePaceSeconds = 0;
        }

        $averagePaceFormatted = sprintf(
            '%d:%02d',
            intdiv($averagePaceSeconds, 60),
            $averagePaceSeconds % 60
        );

        // =========================================
        // BEST PACE
        // =========================================

        $validPaces = $trainings->filter(function ($training) {
            return $training->distance > 0
                && $training->pace > 0;
        });

        $bestPaceSeconds = $validPaces->min('pace') ?? 0;

        $bestPaceFormatted = $bestPaceSeconds > 0
            ? sprintf(
                '%d:%02d',
                intdiv($bestPaceSeconds, 60),
                $bestPaceSeconds % 60
            )
            : '0:00';

        // =========================================
        // THIS WEEK STATISTICS
        // =========================================

        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $weeklyTrainings = $trainings->filter(function ($training) use (
            $startOfWeek,
            $endOfWeek
        ) {
            $date = Carbon::parse($training->training_date);

            return $date->between(
                $startOfWeek,
                $endOfWeek
            );
        });

        $weeklyDistance = $weeklyTrainings->sum('distance');
        $weeklyRuns = $weeklyTrainings->count();

        // =========================================
        // PREVIOUS WEEK CALCULATION
        // =========================================

        $previousWeekStart = Carbon::now()
            ->startOfWeek()
            ->subWeek();

        $previousWeekEnd = $previousWeekStart
            ->copy()
            ->endOfWeek();

        $previousWeekTrainings = $trainings->filter(function ($training) use (
            $previousWeekStart,
            $previousWeekEnd
        ) {
            $date = Carbon::parse($training->training_date);

            return $date->between(
                $previousWeekStart,
                $previousWeekEnd
            );
        });

        $previousWeekDistance = $previousWeekTrainings->sum('distance');
        $previousWeekRuns = $previousWeekTrainings->count();

        // =========================================
        // MILEAGE COMPARISON
        // =========================================

        if ($previousWeekDistance > 0) {
            $weeklyDistanceChange = (
                ($weeklyDistance - $previousWeekDistance)
                / $previousWeekDistance
            ) * 100;
        } else {
            $weeklyDistanceChange = $weeklyDistance > 0 ? 100 : 0;
        }

        $weeklyDistanceChange = round(
            $weeklyDistanceChange,
            1
        );

        if ($weeklyDistance > $previousWeekDistance) {
            $weeklyComparisonStatus = 'increased';
        } elseif ($weeklyDistance < $previousWeekDistance) {
            $weeklyComparisonStatus = 'decreased';
        } else {
            $weeklyComparisonStatus = 'maintained';
        }

       // =========================================
// ACTIVE RUNNING DAYS
// =========================================

$activeRunningDays = $weeklyTrainings
    ->map(function ($training) {
        return Carbon::parse($training->training_date)
            ->toDateString();
    })
    ->unique()
    ->count();

            // =========================================
// MONTHLY RUNNING CONSISTENCY
// =========================================

$monthStart = Carbon::now()->startOfMonth();
$monthEnd = Carbon::now()->endOfMonth();

$monthlyTrainings = $trainings->filter(function ($training) use (
    $monthStart,
    $monthEnd
) {
    $date = Carbon::parse($training->training_date);

    return $date->between($monthStart, $monthEnd);
});

$monthlyDistance = $monthlyTrainings->sum('distance');
$monthlyRuns = $monthlyTrainings->count();

$monthlyActiveDays = $monthlyTrainings
    ->map(function ($training) {
        return Carbon::parse($training->training_date)
            ->toDateString();
    })
    ->unique()
    ->count();

$daysInMonth = Carbon::now()->daysInMonth;

$monthlyConsistencyPercent = $daysInMonth > 0
    ? round(($monthlyActiveDays / $daysInMonth) * 100, 1)
    : 0;

$monthName = Carbon::now()->format('F Y');

// =========================================
// MONTHLY CALENDAR DATA
// =========================================

$dailyDistance = $monthlyTrainings
    ->groupBy(function ($training) {
        return Carbon::parse($training->training_date)
            ->toDateString();
    })
    ->map(function ($group) {
        return round($group->sum('distance'), 2);
    });

$monthlyCalendar = [];

for ($day = 1; $day <= $daysInMonth; $day++) {

   $date = Carbon::now()
    ->startOfMonth()
    ->copy()
    ->day($day);

    $dateKey = $date->toDateString();

    $distance = $dailyDistance->get($dateKey, 0);

    $monthlyCalendar[] = [
        'day' => $day,
        'date' => $dateKey,
        'distance' => $distance,
        'hasRun' => $distance > 0,
    ];
}

        // =========================================
        // WEEKLY DISTANCE CHART - LAST 6 WEEKS
        // =========================================

        $weeklyChart = [];

        for ($i = 5; $i >= 0; $i--) {

            $weekStart = Carbon::now()
                ->startOfWeek()
                ->subWeeks($i);

            $weekEnd = $weekStart
                ->copy()
                ->endOfWeek();

            $distance = $trainings
                ->filter(function ($training) use (
                    $weekStart,
                    $weekEnd
                ) {
                    $date = Carbon::parse(
                        $training->training_date
                    );

                    return $date->between(
                        $weekStart,
                        $weekEnd
                    );
                })
                ->sum('distance');

            $weeklyChart[] = [
                'week' => $weekStart->format('d M'),
                'distance' => round($distance, 2),
            ];
        }

        // =========================================
        // TRAINING TYPE DISTRIBUTION
        // =========================================

        $trainingTypeStats = $trainings
            ->groupBy('training_type')
            ->map(function ($group) {
                return [
                    'count' => $group->count(),
                    'distance' => round(
                        $group->sum('distance'),
                        2
                    ),
                ];
            });

        // =========================================
        // RECENT TRAININGS
        // =========================================

        $recentTrainings = $trainings->take(5);
        // =========================================
// PACE PROGRESS ANALYSIS
// =========================================

$paceTrainings = $trainings
    ->filter(function ($training) {
        return $training->distance > 0
            && $training->pace > 0;
    })
    ->sortBy('training_date')
    ->values();

$paceChart = $paceTrainings
    ->take(-10)
    ->map(function ($training) {
        return [
            'date' => Carbon::parse($training->training_date)
                ->format('d M'),
            'pace' => round($training->pace / 60, 2),
            'paceSeconds' => (int) $training->pace,
            'distance' => round($training->distance, 2),
        ];
    })
    ->values()
    ->toArray();

$paceImprovement = 0;
$paceTrend = 'insufficient';

if (count($paceChart) >= 2) {

    $firstPace = $paceChart[0]['paceSeconds'];
    $lastPace = $paceChart[count($paceChart) - 1]['paceSeconds'];

    if ($firstPace > 0) {

        $paceImprovement = round(
            (($firstPace - $lastPace) / $firstPace) * 100,
            1
        );

        if ($lastPace < $firstPace) {
            $paceTrend = 'improved';
        } elseif ($lastPace > $firstPace) {
            $paceTrend = 'slower';
        } else {
            $paceTrend = 'stable';
        }
    }
}

        // =========================================
// SMART TRAINING INSIGHT
// =========================================

$insightMessages = [];

// -----------------------------------------
// CONSISTENCY ANALYSIS
// -----------------------------------------

if ($totalRuns == 0) {

    $insightMessages[] = 'You have not recorded any running activities yet. Start logging your runs to track your performance.';

} elseif ($weeklyRuns == 0) {

    $insightMessages[] = 'You have previous running records, but no runs recorded this week. Consider planning your next session and maintaining a consistent routine.';

} elseif ($activeRunningDays >= 3) {

    $insightMessages[] = 'Great consistency! You have been active on ' . $activeRunningDays . ' different days this week. Remember to balance training with recovery.';

} else {

    $insightMessages[] = 'You completed ' . $weeklyRuns . ' running sessions this week, covering ' . number_format($weeklyDistance, 2) . ' km. Keep building your routine gradually.';

}


// -----------------------------------------
// WEEKLY MILEAGE ANALYSIS
// -----------------------------------------

if ($weeklyRuns > 0 && $previousWeekDistance > 0) {

    if ($weeklyComparisonStatus == 'increased') {

        $insightMessages[] = 'Your weekly mileage increased by ' . $weeklyDistanceChange . '% compared with last week. Make sure the increase is manageable and allow enough recovery.';

    } elseif ($weeklyComparisonStatus == 'decreased') {

        $insightMessages[] = 'Your weekly mileage decreased by ' . abs($weeklyDistanceChange) . '% compared with last week. This may be a good opportunity to focus on recovery and consistency.';

    } else {

        $insightMessages[] = 'Your weekly mileage remained similar to last week. Consistent training can help build endurance over time.';

    }

}


// -----------------------------------------
// PACE PERFORMANCE ANALYSIS
// -----------------------------------------

if ($paceTrend == 'improved') {

    $insightMessages[] = 'Your latest recorded pace is faster than your earlier run. Continue progressing gradually without neglecting easy runs.';

} elseif ($paceTrend == 'slower') {

    $insightMessages[] = 'Your latest recorded pace is slower than your earlier run. Pace can vary because of fatigue, terrain, weather, and recovery.';

} elseif ($paceTrend == 'stable') {

    $insightMessages[] = 'Your recorded running pace is relatively stable. Continue developing your endurance and maintaining a consistent routine.';

} else {

    $insightMessages[] = 'Record more running sessions to unlock a more meaningful pace performance analysis.';

}


// -----------------------------------------
// FINAL INSIGHT
// -----------------------------------------

$trainingInsight = implode(' ', $insightMessages);
// =========================================
// TRAINING RECOMMENDATIONS
// =========================================

$recommendationTitle = '';
$recommendationType = '';
$recommendationDistance = 0;
$recommendationReason = '';
$recommendationTips = '';

// -----------------------------------------
// CONDITION 1: NO TRAINING DATA
// -----------------------------------------

if ($totalRuns == 0) {

    $recommendationTitle = 'Start Your Running Journey';
    $recommendationType = 'Easy Run';
    $recommendationDistance = 3;
    $recommendationReason = 'Belum terdapat data latihan yang tercatat.';
    $recommendationTips = 'Mulailah dengan jarak pendek dan intensitas ringan sesuai kemampuan.';

// -----------------------------------------
// CONDITION 2: NO RUN THIS WEEK
// -----------------------------------------

} elseif ($weeklyRuns == 0) {

    $recommendationTitle = 'Return to Running';
    $recommendationType = 'Easy Run';
    $recommendationDistance = 5;
    $recommendationReason = 'Kamu belum mencatat latihan lari minggu ini.';
    $recommendationTips = 'Mulai kembali dengan pace santai dan hindari langsung melakukan latihan intensitas tinggi.';

// -----------------------------------------
// CONDITION 3: HIGH WEEKLY MILEAGE INCREASE
// -----------------------------------------

} elseif (
    $previousWeekDistance > 0
    && $weeklyDistanceChange >= 30
) {

    $recommendationTitle = 'Recovery Focus';
    $recommendationType = 'Recovery Run';
    $recommendationDistance = 3;
    $recommendationReason = 'Jarak mingguan meningkat cukup besar dibanding minggu sebelumnya.';
    $recommendationTips = 'Pertimbangkan recovery, kurangi intensitas, dan perhatikan kondisi tubuh.';

// -----------------------------------------
// CONDITION 4: FREQUENT RUNNING
// -----------------------------------------

} elseif ($activeRunningDays >= 4) {

    $recommendationTitle = 'Recovery & Easy Running';
    $recommendationType = 'Easy Run';
    $recommendationDistance = 5;
    $recommendationReason = 'Kamu sudah cukup aktif berlari pada beberapa hari berbeda.';
    $recommendationTips = 'Pertahankan latihan ringan dan sisipkan hari istirahat untuk pemulihan.';

// -----------------------------------------
// CONDITION 5: LOW RUNNING FREQUENCY
// -----------------------------------------

} elseif ($weeklyRuns <= 1) {

    $recommendationTitle = 'Build Your Consistency';
    $recommendationType = 'Easy Run';
    $recommendationDistance = 5;
    $recommendationReason = 'Frekuensi latihan minggu ini masih relatif sedikit.';
    $recommendationTips = 'Fokus membangun rutinitas latihan secara konsisten sebelum meningkatkan intensitas.';

// -----------------------------------------
// CONDITION 6: NORMAL TRAINING
// -----------------------------------------

} else {

    $recommendationTitle = 'Improve Your Endurance';
    $recommendationType = 'Long Run';
    $recommendationDistance = max(
        5,
        round($weeklyDistance * 0.30, 1)
    );
    $recommendationReason = 'Aktivitas latihan minggu ini dapat menjadi dasar untuk mengembangkan daya tahan.';
    $recommendationTips = 'Lakukan latihan dengan intensitas nyaman dan tingkatkan jarak secara bertahap sesuai kemampuan.';
}
// =========================================
// SMART TRAINING RECOMMENDATIONS
// =========================================

$recommendedWorkout = '';
$recommendedDistance = 0;
$recommendedReason = '';
$recommendedType = '';
$recoveryMessage = '';

// -----------------------------------------
// RECOMMENDATION BASED ON WEEKLY ACTIVITY
// -----------------------------------------

if ($weeklyRuns == 0) {

    $recommendedType = 'Easy Run';
    $recommendedWorkout = 'Easy Run';
    $recommendedDistance = 3;
    $recommendedReason = 'Belum ada latihan yang tercatat minggu ini. Mulailah dengan lari ringan untuk membangun kembali rutinitas.';
    $recoveryMessage = 'Mulai dengan intensitas nyaman. Jangan memaksakan pace.';

} elseif ($weeklyRuns == 1) {

    $recommendedType = 'Easy Run';
    $recommendedWorkout = 'Easy Run';
    $recommendedDistance = 4;
    $recommendedReason = 'Kamu baru mencatat satu sesi latihan minggu ini. Tambahkan latihan ringan untuk membangun konsistensi.';
    $recoveryMessage = 'Pastikan tubuh terasa cukup pulih sebelum sesi berikutnya.';

} elseif ($weeklyRuns == 2) {

    $recommendedType = 'Easy Run';
    $recommendedWorkout = 'Easy Run';
    $recommendedDistance = 5;
    $recommendedReason = 'Dua sesi latihan telah tercatat minggu ini. Pertahankan konsistensi dengan latihan ringan dan terkontrol.';
    $recoveryMessage = 'Jaga intensitas tetap nyaman dan prioritaskan pemulihan.';

} else {

    $recommendedType = 'Recovery Run';
    $recommendedWorkout = 'Recovery Run';
    $recommendedDistance = 3;
    $recommendedReason = 'Kamu sudah cukup aktif berlatih minggu ini. Pertimbangkan lari ringan atau istirahat untuk menjaga keseimbangan latihan.';
    $recoveryMessage = 'Hindari menambah intensitas jika tubuh masih lelah. Istirahat juga merupakan bagian dari latihan.';
}

// -----------------------------------------
// WEEKLY TRAINING STATUS
// -----------------------------------------

if ($weeklyRuns >= 4) {

    $trainingFrequencyStatus = 'High Activity';

} elseif ($weeklyRuns >= 2) {

    $trainingFrequencyStatus = 'Moderate Activity';

} elseif ($weeklyRuns == 1) {

    $trainingFrequencyStatus = 'Getting Started';

} else {

    $trainingFrequencyStatus = 'No Activity Yet';
}

// =========================================
// TRAINING LOAD STATUS
// =========================================

$trainingLoadStatus = '';
$trainingLoadDescription = '';
$trainingLoadLevel = 0;

if ($weeklyRuns == 0) {

    $trainingLoadStatus = 'Inactive';
    $trainingLoadDescription = 'Belum ada aktivitas latihan yang tercatat minggu ini.';
    $trainingLoadLevel = 0;

} elseif ($weeklyRuns == 1) {

    $trainingLoadStatus = 'Low';
    $trainingLoadDescription = 'Frekuensi latihan masih rendah. Cobalah membangun rutinitas secara bertahap.';
    $trainingLoadLevel = 1;

} elseif ($weeklyRuns <= 3) {

    $trainingLoadStatus = 'Balanced';
    $trainingLoadDescription = 'Frekuensi latihan cukup teratur. Pertahankan konsistensi dan recovery.';
    $trainingLoadLevel = 2;

} elseif ($weeklyRuns <= 5) {

    $trainingLoadStatus = 'High';
    $trainingLoadDescription = 'Frekuensi latihan cukup tinggi. Pastikan tubuh mendapatkan pemulihan yang cukup.';
    $trainingLoadLevel = 3;

} else {

    $trainingLoadStatus = 'Very High';
    $trainingLoadDescription = 'Frekuensi latihan sangat tinggi. Perhatikan kelelahan dan jangan ragu mengambil hari istirahat.';
    $trainingLoadLevel = 4;

}

// =========================================
// RUNNING PERFORMANCE SCORE
// =========================================

// 1. CONSISTENCY SCORE (40 POINTS)
$consistencyScore = min($activeRunningDays, 4) * 10;

// 2. WEEKLY VOLUME SCORE (40 POINTS)
$volumeScore = min(($weeklyDistance / 30) * 40, 40);

// 3. TRAINING FREQUENCY SCORE (20 POINTS)
$frequencyScore = min($weeklyRuns, 4) * 5;

// TOTAL PERFORMANCE SCORE
$performanceScore = round(
    $consistencyScore + $volumeScore + $frequencyScore
);

// Ensure score is within 0-100
$performanceScore = min(max($performanceScore, 0), 100);

// =========================================
// PERFORMANCE STATUS
// =========================================

if ($performanceScore >= 85) {

    $performanceStatus = 'Excellent';
    $performanceMessage = 'Performa latihan sangat baik. Pertahankan konsistensi dan tetap prioritaskan recovery.';

} elseif ($performanceScore >= 70) {

    $performanceStatus = 'Very Good';
    $performanceMessage = 'Aktivitas latihan sudah cukup baik. Terus tingkatkan konsistensi secara bertahap.';

} elseif ($performanceScore >= 50) {

    $performanceStatus = 'Good';
    $performanceMessage = 'Kamu sudah membangun rutinitas latihan. Pertahankan progres mingguan.';

} elseif ($performanceScore >= 25) {

    $performanceStatus = 'Developing';
    $performanceMessage = 'Performa latihan sedang berkembang. Mulailah membangun konsistensi.';

} else {

    $performanceStatus = 'Getting Started';
    $performanceMessage = 'Mulailah dengan latihan ringan dan bangun rutinitas berlari secara bertahap.';

}

        // =========================================
        // RETURN VIEW
        // =========================================

        return view('insights.index', compact(
            'totalDistance',
            'totalRuns',
            'totalDuration',
            'totalCalories',
            'longestRun',
            'averagePaceFormatted',
            'bestPaceFormatted',
            'weeklyDistance',
            'weeklyRuns',
            'activeRunningDays',
            'weeklyChart',
            'trainingTypeStats',
            'recentTrainings',
            'trainingInsight',
            'previousWeekDistance',
            'previousWeekRuns',
            'weeklyDistanceChange',
            'weeklyComparisonStatus',
            'monthlyDistance',
            'monthlyRuns',
            'monthlyActiveDays',
            'monthlyConsistencyPercent',
            'daysInMonth',
            'monthName',
            'monthlyCalendar',
            'paceChart',
            'paceImprovement',
            'paceTrend',
            'recommendationTitle',
            'recommendationType',
            'recommendationDistance',
            'recommendationReason',
            'recommendationTips',
            'recommendedWorkout',
            'recommendedDistance',
            'recommendedReason',
            'recommendedType',
            'recoveryMessage',
            'trainingFrequencyStatus',
            'trainingLoadStatus',
            'trainingLoadDescription',
            'trainingLoadLevel',
            'consistencyScore',
            'volumeScore',
            'frequencyScore',
            'performanceScore',
            'performanceStatus',
            'performanceMessage'
        ));
    }
}
