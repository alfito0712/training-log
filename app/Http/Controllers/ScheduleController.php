<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    // Menampilkan seluruh jadwal milik user
   

public function index(Request $request)
{
    // Semua jadwal milik user
    $schedules = Schedule::where('user_id', auth()->id())
        ->orderBy('training_date', 'asc')
        ->get();

    // Statistik
    $totalSchedules = $schedules->count();
    $plannedSchedules = $schedules->where('status', 'planned')->count();
    $completedSchedules = $schedules->where('status', 'completed')->count();
    $totalDistance = $schedules->sum('target_distance');

    // Bulan kalender yang dipilih
    $selectedMonth = Carbon::parse(
        $request->query('month', now()->format('Y-m'))
    )->startOfMonth();

    $monthStart = $selectedMonth->copy()->startOfMonth();
    $monthEnd = $selectedMonth->copy()->endOfMonth();

    // Ambil jadwal pada bulan yang dipilih
    $calendarSchedules = Schedule::where('user_id', auth()->id())
        ->whereBetween('training_date', [
            $monthStart->toDateString(),
            $monthEnd->toDateString()
        ])
        ->get()
        ->groupBy(function ($schedule) {
            return Carbon::parse($schedule->training_date)->format('Y-m-d');
        });

    // Kalender dimulai hari Senin
    $calendarStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
    $calendarEnd = $monthEnd->copy()->endOfWeek(Carbon::SUNDAY);

    // Membuat tanggal kalender
    $calendarDays = [];

    for (
        $date = $calendarStart->copy();
        $date <= $calendarEnd;
        $date->addDay()
    ) {
        $dateString = $date->format('Y-m-d');

        $calendarDays[] = [
            'date' => $date->copy(),
            'date_string' => $dateString,
            'is_current_month' => $date->month === $selectedMonth->month,
            'is_today' => $date->isToday(),
            'schedules' => $calendarSchedules->get($dateString, collect()),
        ];
    }

    // Navigasi bulan
    $previousMonth = $selectedMonth->copy()->subMonth()->format('Y-m');
    $nextMonth = $selectedMonth->copy()->addMonth()->format('Y-m');


    // Weekly Training Analytics

    $weekStart = now()->startOfWeek(Carbon::MONDAY);
    $weekEnd = now()->endOfWeek(Carbon::SUNDAY);

    $weeklySchedules = Schedule::where('user_id', auth()->id())
        ->whereBetween('training_date', [
            $weekStart->toDateString(),
            $weekEnd->toDateString()
        ])
        ->get();

    $weeklyDistance = $weeklySchedules->sum('target_distance');

    $weeklyTotal = $weeklySchedules->count();

    $weeklyCompleted = $weeklySchedules
        ->where('status', 'completed')
        ->count();

    // Data jarak setiap hari
    $weeklyMileage = [];

    for ($i = 0; $i < 7; $i++) {
        $day = $weekStart->copy()->addDays($i);

        $weeklyMileage[] = [
            'label' => $day->format('D'),
            'date' => $day->format('d M'),
            'distance' => $weeklySchedules
                ->filter(function ($schedule) use ($day) {
                    return Carbon::parse($schedule->training_date)
                        ->isSameDay($day);
                })
                ->sum('target_distance'),
        ];
    }


    return view('schedules.index', compact(
        'schedules',
        'totalSchedules',
        'plannedSchedules',
        'completedSchedules',
        'totalDistance',
        'selectedMonth',
        'calendarDays',
        'previousMonth',
        'nextMonth',
        'weeklyDistance',
        'weeklyTotal',
        'weeklyCompleted',
        'weeklyMileage'
    ));
}



    // Menampilkan form tambah jadwal
    public function create()
    {
        return view('schedules.create');
    }

    // Menyimpan jadwal baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'training_date' => 'required|date',
            'training_type' => 'required|string|max:255',
            'target_distance' => 'nullable|numeric|min:0',
            'target_duration' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
        ]);

        Schedule::create([
            'user_id' => auth()->id(),
            'training_date' => $validated['training_date'],
            'training_type' => $validated['training_type'],
            'target_distance' => $validated['target_distance'] ?? null,
            'target_duration' => $validated['target_duration'] ?? null,
            'description' => $validated['description'] ?? null,
            'status' => 'planned',
        ]);

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Jadwal latihan berhasil ditambahkan!');
    }

    public function edit(Schedule $schedule)
{
    // Pastikan jadwal milik user yang sedang login
    if ($schedule->user_id !== auth()->id()) {
        abort(403, 'Unauthorized access.');
    }

    return view('schedules.edit', compact('schedule'));
}

public function update(Request $request, Schedule $schedule)
{
    // Pastikan jadwal milik user yang sedang login
    if ($schedule->user_id !== auth()->id()) {
        abort(403, 'Unauthorized access.');
    }

    // Validasi data
    $validated = $request->validate([
        'training_date' => 'required|date',
        'training_type' => 'required|string|max:255',
        'target_distance' => 'nullable|numeric|min:0',
        'target_duration' => 'nullable|integer|min:0',
        'description' => 'nullable|string',
    ]);

    // Update data jadwal
    $schedule->update($validated);

    return redirect()
        ->route('schedules.index')
        ->with('success', 'Training schedule updated successfully!');
}

    // Menghapus jadwal
    public function destroy(Schedule $schedule)
    {
        if ($schedule->user_id !== auth()->id()) {
            abort(403);
        }

        $schedule->delete();

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Jadwal berhasil dihapus!');
    }

    // Menandai jadwal sebagai selesai
    public function complete(Schedule $schedule)
    {
        if ($schedule->user_id !== auth()->id()) {
            abort(403);
        }

        $schedule->update([
            'status' => 'completed',
        ]);

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Latihan berhasil ditandai selesai!');
    }
}
