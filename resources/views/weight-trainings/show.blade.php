
<x-app-layout>

    <div class="min-h-screen bg-[#111111] py-10 text-white">
        <div class="mx-auto max-w-5xl space-y-8 px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-widest text-lime-400">
                        RUNLOG · Strength Training
                    </p>

                    <h1 class="mt-2 text-3xl font-bold">
                        Training Details
                    </h1>

                    <p class="mt-2 text-gray-400">
                        Complete information about your workout session.
                    </p>
                </div>

                <a href="{{ route('weight-trainings.edit', $weightTraining) }}"
                   class="rounded-xl bg-lime-400 px-5 py-3 text-center font-semibold text-black hover:bg-lime-300">
                    Edit Training
                </a>
            </div>

            @php
                $totalSets = $weightTraining->exercises->sum('sets');

                $totalVolume = $weightTraining->exercises->sum(function ($exercise) {
                    return $exercise->sets * $exercise->reps * $exercise->weight_kg;
                });
            @endphp

            {{-- SESSION INFORMATION --}}
            <div class="rounded-2xl border border-[#2C332D] bg-[#1B201C] p-6">

                <p class="text-sm text-lime-400">
                    {{ $weightTraining->training_date->format('d F Y') }}
                </p>

                <h2 class="mt-2 text-2xl font-bold">
                    {{ $weightTraining->session_name }}
                </h2>

                <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">

                    <div class="rounded-xl bg-[#111111] p-4">
                        <p class="text-sm text-gray-400">Exercises</p>
                        <p class="mt-2 text-2xl font-bold">
                            {{ $weightTraining->exercises->count() }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-[#111111] p-4">
                        <p class="text-sm text-gray-400">Total Sets</p>
                        <p class="mt-2 text-2xl font-bold">
                            {{ $totalSets }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-[#111111] p-4">
                        <p class="text-sm text-gray-400">Duration</p>
                        <p class="mt-2 text-2xl font-bold">
                            {{ $weightTraining->duration ?? '-' }}
                            @if ($weightTraining->duration)
                                <span class="text-sm text-gray-400">min</span>
                            @endif
                        </p>
                    </div>

                    <div class="rounded-xl bg-[#111111] p-4">
                        <p class="text-sm text-gray-400">Training Volume</p>
                        <p class="mt-2 text-2xl font-bold text-lime-400">
                            {{ number_format($totalVolume, 1) }}
                            <span class="text-sm">kg</span>
                        </p>
                    </div>

                </div>

                @if ($weightTraining->notes)
                    <div class="mt-6 border-t border-gray-700 pt-5">
                        <p class="text-sm text-gray-400">Workout Notes</p>
                        <p class="mt-2 text-gray-200">
                            {{ $weightTraining->notes }}
                        </p>
                    </div>
                @endif

            </div>

            {{-- EXERCISE DETAILS --}}
            <div class="rounded-2xl border border-[#2C332D] bg-[#1B201C] p-6">

                <h2 class="text-xl font-bold">
                    Exercise Details
                </h2>

                <p class="mt-1 text-sm text-gray-400">
                    All exercises recorded in this session.
                </p>

                <div class="mt-6 space-y-4">

                    @foreach ($weightTraining->exercises as $index => $exercise)

                        @php
                            $exerciseVolume = $exercise->sets * $exercise->reps * $exercise->weight_kg;
                        @endphp

                        <div class="rounded-xl border border-[#343D35] bg-[#111111] p-5">

                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                <div>
                                    <p class="text-sm text-lime-400">
                                        Exercise {{ $index + 1 }}
                                    </p>

                                    <h3 class="mt-1 text-lg font-bold">
                                        {{ $exercise->exercise_name }}
                                    </h3>
                                </div>

                                <div class="text-left sm:text-right">
                                    <p class="text-sm text-gray-400">
                                        Training Volume
                                    </p>

                                    <p class="text-xl font-bold text-lime-400">
                                        {{ number_format($exerciseVolume, 1) }} kg
                                    </p>
                                </div>

                            </div>

                            <div class="mt-5 grid grid-cols-3 gap-3">

                                <div class="rounded-lg bg-[#1B201C] p-3 text-center">
                                    <p class="text-xs text-gray-400">Sets</p>
                                    <p class="mt-1 text-xl font-bold">
                                        {{ $exercise->sets }}
                                    </p>
                                </div>

                                <div class="rounded-lg bg-[#1B201C] p-3 text-center">
                                    <p class="text-xs text-gray-400">Reps</p>
                                    <p class="mt-1 text-xl font-bold">
                                        {{ $exercise->reps }}
                                    </p>
                                </div>

                                <div class="rounded-lg bg-[#1B201C] p-3 text-center">
                                    <p class="text-xs text-gray-400">Weight</p>
                                    <p class="mt-1 text-xl font-bold">
                                        {{ number_format($exercise->weight_kg, 2) }}
                                        <span class="text-xs text-gray-400">kg</span>
                                    </p>
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

            {{-- FOOTER --}}
            <div class="flex flex-col gap-3 border-t border-gray-800 pt-6 sm:flex-row sm:items-center sm:justify-between">

                <p class="text-sm text-gray-500">
                    RUNLOG · Strength Training Analytics
                </p>

                <a href="{{ route('weight-trainings.index') }}"
                   class="text-sm text-lime-400 hover:text-lime-300">
                    ← Back to Weight Training
                </a>

            </div>

        </div>
    </div>

</x-app-layout>
