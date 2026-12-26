<?php

namespace App\Http\Controllers;

use App\Models\WeightTraining;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WeightTrainingController extends Controller
{
    public function index()
    {
        $weightTrainings = Auth::user()
            ->weightTrainings()
            ->with('exercises')
            ->latest('training_date')
            ->paginate(10);

        return view('weight-trainings.index', compact('weightTrainings'));
    }

    public function create()
    {
        return view('weight-trainings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'training_date' => ['required', 'date'],
            'session_name' => ['required', 'string', 'max:255'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],

            'exercises' => ['required', 'array', 'min:1'],
            'exercises.*.exercise_name' => ['required', 'string', 'max:255'],
            'exercises.*.sets' => ['required', 'integer', 'min:1'],
            'exercises.*.reps' => ['required', 'integer', 'min:1'],
            'exercises.*.weight_kg' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($validated) {
            $weightTraining = Auth::user()->weightTrainings()->create([
                'training_date' => $validated['training_date'],
                'session_name' => $validated['session_name'],
                'duration' => $validated['duration'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $weightTraining->exercises()->createMany(
                $validated['exercises']
            );
        });

        return redirect()
            ->route('weight-trainings.index')
            ->with('success', 'Weight Training berhasil ditambahkan.');
    }

    public function show(WeightTraining $weightTraining)
    {
        abort_unless(
            $weightTraining->user_id === Auth::id(),
            403
        );

        $weightTraining->load('exercises');

        return view('weight-trainings.show', compact('weightTraining'));
    }

    public function edit(WeightTraining $weightTraining)
    {
        abort_unless(
            $weightTraining->user_id === Auth::id(),
            403
        );

        $weightTraining->load('exercises');

        return view('weight-trainings.edit', compact('weightTraining'));
    }

    public function update(Request $request, WeightTraining $weightTraining)
    {
        abort_unless(
            $weightTraining->user_id === Auth::id(),
            403
        );

        $validated = $request->validate([
            'training_date' => ['required', 'date'],
            'session_name' => ['required', 'string', 'max:255'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],

            'exercises' => ['required', 'array', 'min:1'],
            'exercises.*.exercise_name' => ['required', 'string', 'max:255'],
            'exercises.*.sets' => ['required', 'integer', 'min:1'],
            'exercises.*.reps' => ['required', 'integer', 'min:1'],
            'exercises.*.weight_kg' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($validated, $weightTraining) {
            $weightTraining->update([
                'training_date' => $validated['training_date'],
                'session_name' => $validated['session_name'],
                'duration' => $validated['duration'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $weightTraining->exercises()->delete();

            $weightTraining->exercises()->createMany(
                $validated['exercises']
            );
        });

        return redirect()
            ->route('weight-trainings.index')
            ->with('success', 'Weight Training berhasil diperbarui.');
    }

    public function destroy(WeightTraining $weightTraining)
    {
        abort_unless(
            $weightTraining->user_id === Auth::id(),
            403
        );

        $weightTraining->delete();

        return redirect()
            ->route('weight-trainings.index')
            ->with('success', 'Weight Training berhasil dihapus.');
    }
}