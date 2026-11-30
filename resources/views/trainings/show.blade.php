<x-app-layout>
    @php
        $durationMinutes = (int) $training->duration;
        $hours = intdiv($durationMinutes, 60);
        $minutes = $durationMinutes % 60;

        $paceSeconds = (int) $training->pace;
        $paceMinutes = intdiv($paceSeconds, 60);
        $paceRemainingSeconds = $paceSeconds % 60;

        $formattedDuration = $hours > 0
            ? $hours . 'h ' . $minutes . 'm'
            : $minutes . ' min';

        $formattedPace = sprintf('%d:%02d', $paceMinutes, $paceRemainingSeconds);
    @endphp

    <div class="min-h-screen bg-[#111111] py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Back Button -->
            <div class="mb-8">
                <a href="{{ route('trainings.index') }}"
                   class="inline-flex items-center text-gray-400 hover:text-lime-400 transition">
                    &larr; Back to Training Log
                </a>
            </div>

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

                <div>
                    <p class="text-sm text-lime-400 font-semibold uppercase tracking-widest">
                        RUNLOG ACTIVITY
                    </p>

                    <h1 class="text-3xl sm:text-4xl font-bold text-white mt-2">
                        {{ $training->training_type }}
                    </h1>

                    <p class="text-gray-400 mt-2">
                        {{ \Carbon\Carbon::parse($training->training_date)->format('l, d F Y') }}
                    </p>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('trainings.edit', $training->id) }}"
                       class="px-5 py-3 rounded-xl bg-lime-400 text-black font-semibold hover:bg-lime-300 transition">
                        Edit Training
                    </a>
                </div>
            </div>

            <!-- Main Distance Card -->
            <div class="bg-[#1C1C1C] border border-gray-800 rounded-2xl p-6 sm:p-10 mb-6">

                <div class="text-center">
                    <p class="text-gray-400 text-sm uppercase tracking-widest">
                        Total Distance
                    </p>

                    <h2 class="text-5xl sm:text-6xl font-bold text-lime-400 mt-4">
                        {{ number_format((float) $training->distance, 2) }}
                        <span class="text-2xl text-gray-400">KM</span>
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-10">

                    <!-- Duration -->
                    <div class="bg-[#252525] rounded-xl p-5">
                        <p class="text-sm text-gray-400">Duration</p>
                        <p class="text-2xl font-bold text-white mt-2">
                            {{ $formattedDuration }}
                        </p>
                    </div>

                    <!-- Pace -->
                    <div class="bg-[#252525] rounded-xl p-5">
                        <p class="text-sm text-gray-400">Average Pace</p>
                        <p class="text-2xl font-bold text-white mt-2">
                            {{ $formattedPace }} <span class="text-sm text-gray-400">/km</span>
                        </p>
                    </div>

                    <!-- Steps -->
                    <div class="bg-[#252525] rounded-xl p-5">
                        <p class="text-sm text-gray-400">Total Steps</p>
                        <p class="text-2xl font-bold text-white mt-2">
                            {{ number_format($training->steps) }}
                            <span class="text-sm text-gray-400">steps</span>
                        </p>
                    </div>

                    <!-- Calories -->
                    <div class="bg-[#252525] rounded-xl p-5">
                        <p class="text-sm text-gray-400">Calories Burned</p>
                        <p class="text-2xl font-bold text-white mt-2">
                            {{ number_format($training->calories) }}
                            <span class="text-sm text-gray-400">kcal</span>
                        </p>
                    </div>

                </div>
            </div>

            <!-- Training Notes -->
            <div class="bg-[#1C1C1C] border border-gray-800 rounded-2xl p-6 sm:p-8">

                <h3 class="text-lg font-semibold text-white mb-4">
                    Training Notes
                </h3>

                @if ($training->notes)
                    <p class="text-gray-300 leading-relaxed whitespace-pre-line">
                        {{ $training->notes }}
                    </p>
                @else
                    <p class="text-gray-500 italic">
                        No notes added for this training session.
                    </p>
                @endif

            </div>

            <!-- Footer -->
            <div class="flex flex-col sm:flex-row justify-between gap-4 mt-8">

                <a href="{{ route('trainings.index') }}"
                   class="px-5 py-3 text-center rounded-xl bg-[#252525] text-gray-300 hover:bg-[#333333] transition">
                    Back to Training List
                </a>

                <a href="{{ route('trainings.edit', $training->id) }}"
                   class="px-5 py-3 text-center rounded-xl bg-lime-400 text-black font-semibold hover:bg-lime-300 transition">
                    Edit This Training
                </a>

            </div>

        </div>
    </div>
</x-app-layout>
