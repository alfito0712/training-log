<?php

namespace App\Http\Controllers;

use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrainingController extends Controller
{
    public function index()
    {
        $trainings = Training::where('user_id', Auth::id())
            ->orderBy('training_date', 'desc')
            ->get();

        return view('trainings.index', compact('trainings'));
    }

    public function create()
    {
        return view('trainings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'training_date' => 'required|date',
            'training_type' => 'required|string|max:255',
            'distance' => 'required|numeric|min:0.01',
            'duration' => 'required|integer|min:1',
            'steps' => 'nullable|integer|min:0',
            'calories' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $distance = (float) $validated['distance'];
        $duration = (int) $validated['duration'];

        $validated['pace'] = (int) round(($duration * 60) / $distance);
        $validated['user_id'] = Auth::id();
        $validated['steps'] = $validated['steps'] ?? 0;
        $validated['calories'] = $validated['calories'] ?? 0;

        Training::create($validated);

        return redirect()
            ->route('trainings.index')
            ->with('success', 'Training berhasil ditambahkan!');
    }

     public function show(Training $training)
    {
        abort_unless((int) $training->user_id === (int) Auth::id(), 403);

        return view('trainings.show', compact('training'));
    }

    public function edit(Training $training)
    {
        abort_unless($training->user_id === Auth::id(), 403);

        return view('trainings.edit', compact('training'));
    }

    public function update(Request $request, Training $training)
    {
        abort_unless($training->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'training_date' => 'required|date',
            'training_type' => 'required|string|max:255',
            'distance' => 'required|numeric|min:0.01',
            'duration' => 'required|integer|min:1',
            'steps' => 'nullable|integer|min:0',
            'calories' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $distance = (float) $validated['distance'];
        $duration = (int) $validated['duration'];

        $validated['pace'] = (int) round(($duration * 60) / $distance);
        $validated['steps'] = $validated['steps'] ?? 0;
        $validated['calories'] = $validated['calories'] ?? 0;

        $training->update($validated);

        return redirect()
            ->route('trainings.index')
            ->with('success', 'Training berhasil diperbarui!');
    }

    public function destroy(Training $training)
    {
        abort_unless($training->user_id === Auth::id(), 403);

        $training->delete();

        return redirect()
            ->route('trainings.index')
            ->with('success', 'Training berhasil dihapus!');
    }
}
