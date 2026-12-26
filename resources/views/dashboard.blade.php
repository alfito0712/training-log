
<x-app-layout>

    <div class="min-h-screen bg-[#101311] text-white py-8">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="flex flex-col md:flex-row md:justify-between
                        md:items-center gap-4 mb-8">

                <div>
                    <p class="text-lime-400 uppercase tracking-[0.3em] text-xs font-bold">
                        Run. Track. Improve.
                    </p>

                    <h1 class="text-3xl md:text-4xl font-bold mt-2">
                        Running Dashboard
                    </h1>

                    <p class="text-gray-400 mt-2">
                        Pantau perkembangan latihan larimu setiap minggu.
                    </p>
                </div>

                <a href="{{ route('trainings.create') }}"
                   class="bg-lime-400 hover:bg-lime-300 text-black
                          font-bold px-6 py-3 rounded-xl text-center transition">
                    + Add New Run
                </a>

            </div>

            
<!-- ============================= -->
<!-- WEEKLY STATISTICS -->
<!-- ============================= -->

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 mb-8">

    <!-- Weekly Distance -->
    <div class="bg-[#1B201C] border border-[#2C332D] rounded-2xl p-6">
        <p class="text-gray-400 text-sm">Weekly Distance</p>

        <h2 class="text-3xl font-bold text-lime-400 mt-3">
            {{ number_format($weeklyDistance, 2) }}
            <span class="text-base">km</span>
        </h2>

        <p class="text-xs text-gray-500 mt-2">
            Total jarak minggu ini
        </p>
    </div>

    <!-- Total Runs -->
    <div class="bg-[#1B201C] border border-[#2C332D] rounded-2xl p-6">
        <p class="text-gray-400 text-sm">Total Runs</p>

        <h2 class="text-3xl font-bold text-lime-400 mt-3">
            {{ $weeklyRuns }}
            <span class="text-base">Runs</span>
        </h2>

        <p class="text-xs text-gray-500 mt-2">
            Sesi latihan minggu ini
        </p>
    </div>

    <!-- Total Duration -->
    <div class="bg-[#1B201C] border border-[#2C332D] rounded-2xl p-6">
        <p class="text-gray-400 text-sm">Total Duration</p>

        @php
            $durationHours = floor($weeklyDuration / 60);
            $durationMinutes = $weeklyDuration % 60;
        @endphp

        <h2 class="text-3xl font-bold text-lime-400 mt-3">
            @if($durationHours > 0)
                {{ $durationHours }}h {{ $durationMinutes }}m
            @else
                {{ $durationMinutes }} min
            @endif
        </h2>

        <p class="text-xs text-gray-500 mt-2">
            Total waktu lari minggu ini
        </p>
    </div>

    <!-- Average Pace -->
    <div class="bg-[#1B201C] border border-[#2C332D] rounded-2xl p-6">
        <p class="text-gray-400 text-sm">Average Pace</p>

        <h2 class="text-3xl font-bold text-lime-400 mt-3">
            {{ $averagePaceFormatted }}
            <span class="text-base">/km</span>
        </h2>

        <p class="text-xs text-gray-500 mt-2">
            Rata-rata pace minggu ini
        </p>
    </div>

    <!-- Calories -->
    <div class="bg-[#1B201C] border border-[#2C332D] rounded-2xl p-6">
        <p class="text-gray-400 text-sm">Calories Burned</p>

        <h2 class="text-3xl font-bold text-lime-400 mt-3">
            {{ number_format($weeklyCalories) }}
            <span class="text-base">kcal</span>
        </h2>

        <p class="text-xs text-gray-500 mt-2">
            Kalori minggu ini
        </p>
    </div>

</div>


<!-- ============================= -->
<!-- WEEKLY PROGRESS -->
<!-- ============================= -->

<div class="bg-[#1B201C] border border-[#2C332D]
            rounded-2xl p-6 mb-8 hover:border-lime-400 transition">

    <div class="flex flex-col md:flex-row
                md:justify-between md:items-center gap-6">

        <!-- Progress Information -->
        <div>
            <p class="text-gray-400 text-sm">
                Weekly Progress
            </p>

            <h2 class="text-3xl font-bold mt-2
                @if($weeklyProgressStatus === 'Increased')
                    text-lime-400
                @elseif($weeklyProgressStatus === 'Decreased')
                    text-red-400
                @else
                    text-white
                @endif">

                @if($previousWeekDistance > 0)
                    {{ $weeklyProgress > 0 ? '+' : '' }}{{ number_format($weeklyProgress, 1) }}%
                @elseif($weeklyDistance > 0)
                    New Activity
                @else
                    0%
                @endif
            </h2>

            <p class="text-sm text-gray-400 mt-2">
                @if($weeklyProgressStatus === 'Increased')
                    Volume latihan meningkat dibanding minggu lalu.
                @elseif($weeklyProgressStatus === 'Decreased')
                    Volume latihan menurun dibanding minggu lalu.
                @elseif($weeklyProgressStatus === 'Stable')
                    Volume latihan sama dengan minggu lalu.
                @else
                    Mulai catat latihanmu minggu ini.
                @endif
            </p>
        </div>

        <!-- Comparison -->
        <div class="grid grid-cols-2 gap-4 sm:gap-8">

            <div class="bg-[#242A25] rounded-xl p-4 border border-[#303A32]">
                <p class="text-xs text-gray-500">
                    Previous Week
                </p>

                <p class="text-xl sm:text-2xl font-bold text-gray-300 mt-2">
                    {{ number_format($previousWeekDistance, 2) }}
                    <span class="text-sm">km</span>
                </p>
            </div>

            <div class="bg-[#242A25] rounded-xl p-4 border border-[#303A32]">
                <p class="text-xs text-gray-500">
                    This Week
                </p>

                <p class="text-xl sm:text-2xl font-bold text-lime-400 mt-2">
                    {{ number_format($weeklyDistance, 2) }}
                    <span class="text-sm">km</span>
                </p>
            </div>

        </div>

    </div>

</div>


<!-- ============================= -->
<!-- ALL-TIME STATISTICS -->
<!-- ============================= -->

<div class="mb-8">

    <div class="mb-5">
        <h2 class="text-xl font-bold text-white">
            All-Time Statistics
        </h2>

        <p class="text-sm text-gray-400 mt-1">
            Statistik seluruh aktivitas lari yang tercatat
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <!-- Total Distance -->
        <div class="bg-[#1B201C] border border-[#2C332D]
                    rounded-2xl p-6 hover:border-lime-400 transition">

            <p class="text-gray-400 text-sm">
                Total Distance
            </p>

            <h2 class="text-3xl font-bold text-lime-400 mt-3">
                {{ number_format($totalDistance, 2) }}
                <span class="text-base">km</span>
            </h2>

            <p class="text-xs text-gray-500 mt-2">
                Total jarak sepanjang waktu
            </p>
        </div>

        <!-- Total Sessions -->
        <div class="bg-[#1B201C] border border-[#2C332D]
                    rounded-2xl p-6 hover:border-lime-400 transition">

            <p class="text-gray-400 text-sm">
                Total Sessions
            </p>

            <h2 class="text-3xl font-bold text-lime-400 mt-3">
                {{ $totalSessions }}
                <span class="text-base">Runs</span>
            </h2>

            <p class="text-xs text-gray-500 mt-2">
                Total seluruh sesi latihan
            </p>
        </div>

        <!-- Longest Run -->
        <div class="bg-[#1B201C] border border-[#2C332D]
                    rounded-2xl p-6 hover:border-lime-400 transition">

            <p class="text-gray-400 text-sm">
                Longest Run
            </p>

            <h2 class="text-3xl font-bold text-lime-400 mt-3">
                {{ number_format($longestRun ?? 0, 2) }}
                <span class="text-base">km</span>
            </h2>

            <p class="text-xs text-gray-500 mt-2">
                Jarak terjauh satu sesi
            </p>
        </div>

        <!-- Best Pace -->
        <div class="bg-[#1B201C] border border-[#2C332D]
                    rounded-2xl p-6 hover:border-lime-400 transition">

            <p class="text-gray-400 text-sm">
                Best Pace
            </p>

            <h2 class="text-3xl font-bold text-lime-400 mt-3">
                {{ $bestPaceFormatted }}
                <span class="text-base">/km</span>
            </h2>

            <p class="text-xs text-gray-500 mt-2">
                Pace tercepat yang tercatat
            </p>
        </div>

    </div>

</div>

<!-- ============================= -->
<!-- WEIGHT TRAINING OVERVIEW -->
<!-- ============================= -->

<div class="mb-8">

    <div class="mb-5">
        <h2 class="text-xl font-bold text-white">
            Weight Training Overview
        </h2>

        <p class="text-sm text-gray-400 mt-1">
            Statistik seluruh aktivitas latihan beban yang tercatat
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <!-- Total Weight Sessions -->
        <div class="bg-[#1B201C] border border-[#2C332D]
                    rounded-2xl p-6 hover:border-lime-400 transition">

            <p class="text-gray-400 text-sm">
                Total Weight Sessions
            </p>

            <h2 class="text-3xl font-bold text-lime-400 mt-3">
                {{ $totalWeightSessions }}
                <span class="text-base">Sessions</span>
            </h2>

            <p class="text-xs text-gray-500 mt-2">
                Total sesi latihan beban
            </p>
        </div>

        <!-- Total Exercises -->
        <div class="bg-[#1B201C] border border-[#2C332D]
                    rounded-2xl p-6 hover:border-lime-400 transition">

            <p class="text-gray-400 text-sm">
                Total Exercises
            </p>

            <h2 class="text-3xl font-bold text-lime-400 mt-3">
                {{ $totalWeightExercises }}
                <span class="text-base">Exercises</span>
            </h2>

            <p class="text-xs text-gray-500 mt-2">
                Total gerakan latihan
            </p>
        </div>

        <!-- Total Sets -->
        <div class="bg-[#1B201C] border border-[#2C332D]
                    rounded-2xl p-6 hover:border-lime-400 transition">

            <p class="text-gray-400 text-sm">
                Total Sets
            </p>

            <h2 class="text-3xl font-bold text-lime-400 mt-3">
                {{ $totalWeightSets }}
                <span class="text-base">Sets</span>
            </h2>

            <p class="text-xs text-gray-500 mt-2">
                Total set dari seluruh latihan
            </p>
        </div>

        <!-- Total Training Volume -->
        <div class="bg-[#1B201C] border border-[#2C332D]
                    rounded-2xl p-6 hover:border-lime-400 transition">

            <p class="text-gray-400 text-sm">
                Total Training Volume
            </p>

            <h2 class="text-3xl font-bold text-lime-400 mt-3">
                {{ number_format($totalWeightVolume, 2) }}
                <span class="text-base">kg</span>
            </h2>

            <p class="text-xs text-gray-500 mt-2">
                Total volume seluruh latihan beban
            </p>
        </div>

    </div>

    <div class="mt-4">
        <a href="{{ route('weight-trainings.index') }}"
           class="inline-block text-sm font-semibold text-lime-400
                  hover:text-lime-300 transition">
            View Weight Training History →
        </a>
    </div>

</div>

<!-- ============================= -->
<!-- WEEKLY RUNNING ACTIVITY -->
<!-- ============================= -->

<div class="bg-[#1B201C] border border-[#2C332D]
            rounded-2xl p-6 mb-8">

    <!-- Chart Header -->
    <div class="flex flex-col sm:flex-row
                sm:justify-between sm:items-center gap-4 mb-8">

        <div>
            <h2 class="text-xl font-bold text-white">
                Weekly Running Activity
            </h2>

            <p class="text-gray-400 text-sm mt-1">
                Jarak lari harian minggu ini
            </p>
        </div>

        <!-- Weekly Summary -->
        <div class="bg-[#242A25] rounded-xl px-5 py-3
                    border border-[#303A32]">

            <p class="text-gray-400 text-xs uppercase tracking-wider">
                Total This Week
            </p>

            <p class="text-lime-400 text-2xl font-bold mt-1">
                {{ number_format($weeklyDistance, 2) }} km
            </p>

        </div>

    </div>

   
<!-- CHART -->
@php
    $maxDistance = max(
        collect($weeklyChart)->max('distance'),
        1
    );
@endphp

<div class="w-full mt-8">

    <div class="flex items-end justify-between gap-3 h-[260px]">

        @foreach($weeklyChart as $chart)

            @php
                $barHeight = $chart['distance'] > 0
                    ? ($chart['distance'] / $maxDistance) * 180
                    : 4;
            @endphp

            <div class="flex-1 h-full flex flex-col
                        items-center justify-end min-w-0">

                <!-- Distance Label -->
                <span class="text-xs text-gray-400 mb-2">
                    {{ number_format($chart['distance'], 1) }}
                </span>

                <!-- Bar -->
                <div
                    class="w-full max-w-[48px] rounded-t-lg
                           bg-lime-400 hover:bg-lime-300
                           transition-all duration-500"
                    style="height: {{ $barHeight }}px; min-height: 4px;">
                </div>

                <!-- Day -->
                <span class="text-xs text-gray-400 mt-3">
                    {{ $chart['day'] }}
                </span>

            </div>

        @endforeach

    </div>

</div>


            <!-- Recent Activity -->
            <div class="bg-[#1B201C] border border-[#2C332D]
                        rounded-2xl overflow-hidden">

                <div class="p-6 flex justify-between items-center">

                    <div>
                        <h2 class="text-xl font-bold">
                            Recent Activity
                        </h2>

                        <p class="text-sm text-gray-400 mt-1">
                            Catatan latihan terakhirmu
                        </p>
                    </div>

                    <a href="{{ route('trainings.index') }}"
                       class="text-lime-400 hover:text-lime-300 text-sm font-semibold">
                        View All →
                    </a>

                </div>

                <div class="overflow-x-auto">

                    <table class="min-w-full text-sm">

                        <thead class="bg-[#242A25] text-gray-400">

                            <tr>
                                <th class="text-left px-6 py-4">Date</th>
                                <th class="text-left px-6 py-4">Type</th>
                                <th class="text-left px-6 py-4">Distance</th>
                                <th class="text-left px-6 py-4">Duration</th>
                                <th class="text-left px-6 py-4">Pace</th>
                            </tr>

                        </thead>

                        <tbody class="divide-y divide-[#2C332D]">

                            @forelse($recentTrainings as $training)

                                <tr class="hover:bg-[#242A25] transition">

                                    <td class="px-6 py-4 text-gray-300">
                                        {{ \Carbon\Carbon::parse($training->training_date)->format('d M Y') }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="bg-[#303A2C] text-lime-400
                                                     px-3 py-1 rounded-full text-xs">
                                            {{ $training->training_type }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 font-bold text-white">
                                        {{ number_format($training->distance, 2) }} km
                                    </td>

                                    <td class="px-6 py-4 text-gray-300">
                                        {{ $training->duration }} min
                                    </td>

                                    <td class="px-6 py-4 text-lime-400">
                                        {{ $training->pace ?? '-' }}/km
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="text-center px-6 py-12">

                                        <p class="text-gray-400">
                                            Belum ada data latihan.
                                        </p>

                                        <a href="{{ route('trainings.create') }}"
                                           class="inline-block mt-4 bg-lime-400 text-black
                                                  px-5 py-2 rounded-lg font-bold">
                                            Add Your First Run
                                        </a>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>

{{-- WEEKLY MILEAGE GOAL --}}
<div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 mt-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row justify-between gap-4 mb-6">

        <div>
            <h3 class="text-xl font-bold text-white">
                Weekly Mileage Goal
            </h3>

            <p class="text-sm text-gray-400 mt-1">
                Set your weekly running distance target
            </p>
        </div>

        <div class="text-right">
            <span class="text-3xl font-bold text-lime-400">
                {{ number_format($weeklyDistance, 2) }}
            </span>

            <span class="text-gray-400 text-sm">
                / {{ number_format($weeklyGoal, 1) }} km
            </span>
        </div>

    </div>

    {{-- PROGRESS BAR --}}
    <div class="w-full bg-gray-800 rounded-full h-3 overflow-hidden">

        <div
            class="bg-lime-400 h-3 rounded-full transition-all duration-700"
            style="width: {{ $weeklyGoalProgress }}%"
        ></div>

    </div>

    {{-- PROGRESS INFORMATION --}}
    <div class="flex justify-between items-center mt-3 text-sm">

        <p class="text-gray-400">
            {{ number_format($weeklyGoalProgress, 1) }}% completed
        </p>

        <p class="text-lime-400 font-medium">
            @if($weeklyGoalRemaining > 0)
                {{ number_format($weeklyGoalRemaining, 2) }} km remaining
            @else
                Goal achieved!
            @endif
        </p>

    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="mt-4 bg-lime-400/10 border border-lime-400/30 text-lime-400 rounded-lg px-4 py-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- UPDATE GOAL FORM --}}
    <div class="border-t border-gray-800 mt-6 pt-6">

        <form
            action="{{ route('dashboard.weekly-goal') }}"
            method="POST"
            class="flex flex-col sm:flex-row gap-3"
        >

            @csrf
            @method('PATCH')

            <div class="flex-1">

                <label
                    for="weekly_goal_km"
                    class="block text-sm font-medium text-gray-300 mb-2"
                >
                    Weekly Distance Target (KM)
                </label>

                <input
                    type="number"
                    name="weekly_goal_km"
                    id="weekly_goal_km"
                    value="{{ old('weekly_goal_km', $weeklyGoal) }}"
                    min="1"
                    max="500"
                    step="0.1"
                    required
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-lime-400 focus:ring-lime-400"
                >

                @error('weekly_goal_km')
                    <p class="text-red-400 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <div class="flex items-end">

                <button
                    type="submit"
                    class="w-full sm:w-auto bg-lime-400 hover:bg-lime-300 text-gray-900 font-bold px-6 py-3 rounded-lg transition duration-200"
                >
                    Update Goal
                </button>

            </div>

        </form>

    </div>

</div>
