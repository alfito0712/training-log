<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Training;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    // Menampilkan semua riwayat latihan
    public function index(Request $request)
    {
        $trainings = Training::where('user_id', $request->user()->id)
            ->orderBy('training_date', 'desc')
            ->get();

        return response()->json([
            'message' => 'Riwayat latihan berhasil diambil.',
            'data' => $trainings,
        ]);
    }

    // Menambahkan riwayat latihan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'training_date' => 'required|date',
            'distance' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:0',
            'pace' => 'nullable|string|max:255',
            'training_type' => 'required|string|max:255',
            'steps' => 'nullable|integer|min:0',
            'calories' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $training = Training::create([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);

        return response()->json([
            'message' => 'Riwayat latihan berhasil ditambahkan.',
            'data' => $training,
        ], 201);
    }

    // Menampilkan satu riwayat latihan
    public function show(Request $request, string $id)
    {
        $training = Training::where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json([
            'data' => $training,
        ]);
    }

    // Mengubah riwayat latihan
    public function update(Request $request, string $id)
    {
        $training = Training::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'training_date' => 'sometimes|required|date',
            'distance' => 'sometimes|required|numeric|min:0',
            'duration' => 'sometimes|required|integer|min:0',
            'pace' => 'sometimes|nullable|string|max:255',
            'training_type' => 'sometimes|required|string|max:255',
            'steps' => 'sometimes|nullable|integer|min:0',
            'calories' => 'sometimes|nullable|integer|min:0',
            'notes' => 'sometimes|nullable|string',
        ]);

        $training->update($validated);

        return response()->json([
            'message' => 'Riwayat latihan berhasil diperbarui.',
            'data' => $training,
        ]);
    }

    // Menghapus riwayat latihan
    public function destroy(Request $request, string $id)
    {
        $training = Training::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $training->delete();

        return response()->json([
            'message' => 'Riwayat latihan berhasil dihapus.',
        ]);
    }
}
