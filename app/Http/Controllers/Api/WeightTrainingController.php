<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WeightTraining;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WeightTrainingController extends Controller
{
    // Menampilkan seluruh sesi latihan beban
    public function index(Request $request)
    {
        $sessions = WeightTraining::with('exercises')
            ->where('user_id', $request->user()->id)
            ->orderBy('training_date', 'desc')
            ->get();

        return response()->json([
            'message' => 'Data latihan beban berhasil diambil.',
            'data' => $sessions,
        ]);
    }

    // Menambahkan sesi latihan beserta gerakannya
    public function store(Request $request)
    {
        $validated = $request->validate([
            'training_date' => 'required|date',
            'session_name' => 'required|string|max:255',
            'duration' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',

            'exercises' => 'nullable|array',
            'exercises.*.exercise_name' => 'required|string|max:255',
            'exercises.*.sets' => 'required|integer|min:1',
            'exercises.*.reps' => 'required|integer|min:1',
            'exercises.*.weight_kg' => 'nullable|numeric|min:0',
        ]);

        $session = DB::transaction(function () use ($validated, $request) {
            $session = WeightTraining::create([
                'user_id' => $request->user()->id,
                'training_date' => $validated['training_date'],
                'session_name' => $validated['session_name'],
                'duration' => $validated['duration'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            if (!empty($validated['exercises'])) {
                $session->exercises()->createMany(
                    $validated['exercises']
                );
            }

            return $session;
        });

        return response()->json([
            'message' => 'Sesi latihan beban berhasil ditambahkan.',
            'data' => $session->load('exercises'),
        ], 201);
    }

    // Menampilkan detail satu sesi latihan
    public function show(Request $request, string $id)
    {
        $session = WeightTraining::with('exercises')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json([
            'data' => $session,
        ]);
    }

    // Mengubah sesi latihan dan daftar gerakannya
    public function update(Request $request, string $id)
    {
        $session = WeightTraining::where(
            'user_id',
            $request->user()->id
        )->findOrFail($id);

        $validated = $request->validate([
            'training_date' => 'sometimes|required|date',
            'session_name' => 'sometimes|required|string|max:255',
            'duration' => 'sometimes|nullable|integer|min:0',
            'notes' => 'sometimes|nullable|string',

            'exercises' => 'sometimes|array',
            'exercises.*.exercise_name' => 'required|string|max:255',
            'exercises.*.sets' => 'required|integer|min:1',
            'exercises.*.reps' => 'required|integer|min:1',
            'exercises.*.weight_kg' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($session, $validated) {
            $session->update([
                'training_date' => $validated['training_date'] ?? $session->training_date,
                'session_name' => $validated['session_name'] ?? $session->session_name,
                'duration' => $validated['duration'] ?? $session->duration,
                'notes' => $validated['notes'] ?? $session->notes,
            ]);

            if (array_key_exists('exercises', $validated)) {
                $session->exercises()->delete();

                if (!empty($validated['exercises'])) {
                    $session->exercises()->createMany(
                        $validated['exercises']
                    );
                }
            }
        });

        return response()->json([
            'message' => 'Sesi latihan beban berhasil diperbarui.',
            'data' => $session->load('exercises'),
        ]);
    }

    // Menghapus sesi latihan beserta gerakannya
    public function destroy(Request $request, string $id)
    {
        $session = WeightTraining::where(
            'user_id',
            $request->user()->id
        )->findOrFail($id);

        $session->delete();

        return response()->json([
            'message' => 'Sesi latihan beban berhasil dihapus.',
        ]);
    }
}
