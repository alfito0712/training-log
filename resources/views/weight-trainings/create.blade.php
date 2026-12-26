
<x-app-layout>

    <div class="min-h-screen bg-[#111111] py-10 text-white">
        <div class="mx-auto max-w-5xl space-y-8 px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-lime-400">
                    RUNLOG · Strength Training
                </p>

                <h1 class="mt-2 text-3xl font-bold">
                    Add Weight Training
                </h1>

                <p class="mt-2 text-gray-400">
                    Record your workout session and exercises.
                </p>
            </div>

            {{-- VALIDATION ERRORS --}}
            @if ($errors->any())
                <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-red-400">
                    <p class="mb-2 font-semibold">Please check the following errors:</p>
                    <ul class="list-inside list-disc text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('weight-trainings.store') }}"
                  method="POST"
                  x-data="{
                      exercises: @js(old('exercises', [
                          [
                              'exercise_name' => '',
                              'sets' => 3,
                              'reps' => 10,
                              'weight_kg' => 0
                          ]
                      ]))
                  }">

                @csrf

                {{-- SESSION INFORMATION --}}
                <div class="rounded-2xl border border-[#2C332D] bg-[#1B201C] p-6">

                    <h2 class="text-xl font-bold">Session Information</h2>

                    <p class="mt-1 text-sm text-gray-400">
                        Enter the basic information about your workout.
                    </p>

                    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">

                        {{-- SESSION NAME --}}
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-300">
                                Session Name
                            </label>

                            <input type="text"
                                   name="session_name"
                                   value="{{ old('session_name') }}"
                                   placeholder="Example: Upper Body"
                                   required
                                   class="w-full rounded-xl border border-[#343D35] bg-[#111111] px-4 py-3 text-white placeholder-gray-500 focus:border-lime-400 focus:ring-lime-400">
                        </div>

                        {{-- DATE --}}
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-300">
                                Training Date
                            </label>

                            <input type="date"
                                   name="training_date"
                                   value="{{ old('training_date', date('Y-m-d')) }}"
                                   required
                                   class="w-full rounded-xl border border-[#343D35] bg-[#111111] px-4 py-3 text-white focus:border-lime-400 focus:ring-lime-400">
                        </div>

                        {{-- DURATION --}}
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-300">
                                Duration (Minutes)
                            </label>

                            <input type="number"
                                   name="duration"
                                   value="{{ old('duration') }}"
                                   min="1"
                                   placeholder="Example: 60"
                                   class="w-full rounded-xl border border-[#343D35] bg-[#111111] px-4 py-3 text-white placeholder-gray-500 focus:border-lime-400 focus:ring-lime-400">
                        </div>

                        {{-- NOTES --}}
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-300">
                                Notes
                            </label>

                            <textarea name="notes"
                                      rows="2"
                                      placeholder="Additional workout notes..."
                                      class="w-full rounded-xl border border-[#343D35] bg-[#111111] px-4 py-3 text-white placeholder-gray-500 focus:border-lime-400 focus:ring-lime-400">{{ old('notes') }}</textarea>
                        </div>

                    </div>
                </div>

                {{-- EXERCISES --}}
                <div class="mt-6 rounded-2xl border border-[#2C332D] bg-[#1B201C] p-6">

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <h2 class="text-xl font-bold">Exercises</h2>

                            <p class="mt-1 text-sm text-gray-400">
                                Add all exercises performed in this session.
                            </p>
                        </div>

                        <button type="button"
                                @click="exercises.push({
                                    exercise_name: '',
                                    sets: 3,
                                    reps: 10,
                                    weight_kg: 0
                                })"
                                class="rounded-xl border border-lime-400/40 px-4 py-2 text-sm font-semibold text-lime-400 transition hover:bg-lime-400/10">
                            + Add Exercise
                        </button>

                    </div>

                    {{-- EXERCISE LIST --}}
                    <div class="mt-6 space-y-5">

                        <template x-for="(exercise, index) in exercises" :key="index">

                            <div class="rounded-xl border border-[#343D35] bg-[#111111] p-5">

                                <div class="mb-5 flex items-center justify-between">

                                    <h3 class="font-semibold text-lime-400">
                                        Exercise <span x-text="index + 1"></span>
                                    </h3>

                                    <button type="button"
                                            @click="exercises.splice(index, 1)"
                                            x-show="exercises.length > 1"
                                            class="text-sm text-red-400 hover:text-red-300">
                                        Remove
                                    </button>

                                </div>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

                                    {{-- EXERCISE NAME --}}
                                    <div class="sm:col-span-2 lg:col-span-4">
                                        <label class="mb-2 block text-sm text-gray-400">
                                            Exercise Name
                                        </label>

                                        <input type="text"
                                               :name="'exercises[' + index + '][exercise_name]'"
                                               x-model="exercise.exercise_name"
                                               placeholder="Example: Bench Press"
                                               required
                                               class="w-full rounded-lg border border-[#343D35] bg-[#1B201C] px-4 py-3 text-white placeholder-gray-500 focus:border-lime-400 focus:ring-lime-400">
                                    </div>

                                    {{-- SETS --}}
                                    <div>
                                        <label class="mb-2 block text-sm text-gray-400">
                                            Sets
                                        </label>

                                        <input type="number"
                                               :name="'exercises[' + index + '][sets]'"
                                               x-model="exercise.sets"
                                               min="1"
                                               required
                                               class="w-full rounded-lg border border-[#343D35] bg-[#1B201C] px-4 py-3 text-white focus:border-lime-400 focus:ring-lime-400">
                                    </div>

                                    {{-- REPS --}}
                                    <div>
                                        <label class="mb-2 block text-sm text-gray-400">
                                            Reps
                                        </label>

                                        <input type="number"
                                               :name="'exercises[' + index + '][reps]'"
                                               x-model="exercise.reps"
                                               min="1"
                                               required
                                               class="w-full rounded-lg border border-[#343D35] bg-[#1B201C] px-4 py-3 text-white focus:border-lime-400 focus:ring-lime-400">
                                    </div>

                                    {{-- WEIGHT --}}
                                    <div>
                                        <label class="mb-2 block text-sm text-gray-400">
                                            Weight (kg)
                                        </label>

                                        <input type="number"
                                               :name="'exercises[' + index + '][weight_kg]'"
                                               x-model="exercise.weight_kg"
                                               min="0"
                                               step="0.01"
                                               required
                                               class="w-full rounded-lg border border-[#343D35] bg-[#1B201C] px-4 py-3 text-white focus:border-lime-400 focus:ring-lime-400">
                                    </div>

                                    {{-- VOLUME PREVIEW --}}
                                    <div>
                                        <label class="mb-2 block text-sm text-gray-400">
                                            Training Volume
                                        </label>

                                        <div class="rounded-lg border border-[#343D35] bg-[#1B201C] px-4 py-3 text-lime-400">
                                            <span x-text="(Number(exercise.sets || 0) * Number(exercise.reps || 0) * Number(exercise.weight_kg || 0)).toFixed(1)"></span>
                                            kg
                                        </div>
                                    </div>

                                </div>

                            </div>

                        </template>

                    </div>

                </div>

                {{-- BUTTONS --}}
                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                    <a href="{{ route('weight-trainings.index') }}"
                       class="rounded-xl border border-gray-600 px-6 py-3 text-center font-semibold text-gray-300 transition hover:bg-gray-800">
                        Cancel
                    </a>

                    <button type="submit"
                            class="rounded-xl bg-lime-400 px-6 py-3 font-semibold text-black transition hover:bg-lime-300">
                        Save Weight Training
                    </button>

                </div>

            </form>

        </div>
    </div>

</x-app-layout>
