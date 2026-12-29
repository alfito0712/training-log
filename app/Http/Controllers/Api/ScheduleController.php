<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $schedules = Schedule::where('user_id', $request->user()->id)
            ->orderBy('training_date', 'asc')
            ->get();

        return response()->json([
            'message' => 'Daftar jadwal berhasil diambil.',
            'data' => $schedules,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'training_date' => 'required|date',
            'training_type' => 'required|string|max:255',
            'target_distance' => 'nullable|numeric|min:0',
            'target_duration' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $schedule = Schedule::create([
            ...$validated,
            'user_id' => $request->user()->id,
            'status' => 'planned',
        ]);

        return response()->json([
            'message' => 'Jadwal berhasil ditambahkan.',
            'data' => $schedule,
        ], 201);
    }

    public function show(Request $request, string $id)
    {
        $schedule = Schedule::where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json(['data' => $schedule]);
    }

    public function update(Request $request, string $id)
    {
        $schedule = Schedule::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'training_date' => 'sometimes|required|date',
            'training_type' => 'sometimes|required|string|max:255',
            'target_distance' => 'sometimes|nullable|numeric|min:0',
            'target_duration' => 'sometimes|nullable|integer|min:0',
            'description' => 'sometimes|nullable|string',
            'status' => 'sometimes|required|in:planned,completed',
        ]);

        $schedule->update($validated);

        return response()->json([
            'message' => 'Jadwal berhasil diperbarui.',
            'data' => $schedule,
        ]);
    }

    public function destroy(Request $request, string $id)
    {
        $schedule = Schedule::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $schedule->delete();

        return response()->json([
            'message' => 'Jadwal berhasil dihapus.',
        ]);
    }

    public function complete(Request $request, string $id)
    {
        $schedule = Schedule::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $schedule->update(['status' => 'completed']);

        return response()->json([
            'message' => 'Latihan berhasil ditandai selesai.',
            'data' => $schedule,
        ]);
    }
}
