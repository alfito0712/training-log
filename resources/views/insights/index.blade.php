<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-white">
            Training Insight
        </h2>
    </x-slot>

    @php
        $hours = intdiv((int) $totalDuration, 60);
        $minutes = (int) $totalDuration % 60;

        $maxWeeklyDistance = max(
            collect($weeklyChart)->max('distance') ?? 0,
            1
        );

        $totalTypeCount = max(
            collect($trainingTypeStats)->sum('count'),
            1
        );
    @endphp

    <div class="min-h-screen bg-[#111111] py-8 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- HEADER --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <p class="text-sm font-medium uppercase tracking-[0.2em] text-lime-400">
                        RUNLOG ANALYTICS
                    </p>

                    <h1 class="mt-2 text-3xl font-bold tracking-tight">
                        Training Insight
                    </h1>

                    <p class="mt-2 text-gray-400">
                        Analyze your running performance and training progress.
                    </p>
                </div>

                <a href="{{ route('trainings.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-gray-700
                          px-5 py-3 text-sm font-semibold text-gray-300
                          hover:border-lime-400 hover:text-lime-400 transition">
                    View Training History
                </a>
            </div>


            {{-- OVERVIEW STATISTICS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                {{-- Total Distance --}}
                <div class="rounded-2xl border border-gray-800 bg-[#1B1B1B] p-6">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-400">Total Distance</p>

                        <div class="flex h-10 w-10 items-center justify-center
                                    rounded-xl bg-lime-400/10 text-lime-400">
                            <span class="text-lg">↗</span>
                        </div>
                    </div>

                    <h3 class="mt-4 text-3xl font-bold text-white">
                        {{ number_format($totalDistance, 2) }}
                        <span class="text-lg text-lime-400">km</span>
                    </h3>

                    <p class="mt-2 text-xs text-gray-500">
                        Total accumulated running distance
                    </p>
                </div>


                {{-- Total Runs --}}
                <div class="rounded-2xl border border-gray-800 bg-[#1B1B1B] p-6">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-400">Total Runs</p>

                        <div class="flex h-10 w-10 items-center justify-center
                                    rounded-xl bg-lime-400/10 text-lime-400">
                            <span class="text-lg">◎</span>
                        </div>
                    </div>

                    <h3 class="mt-4 text-3xl font-bold text-white">
                        {{ $totalRuns }}
                        <span class="text-lg text-lime-400">runs</span>
                    </h3>

                    <p class="mt-2 text-xs text-gray-500">
                        Total recorded running sessions
                    </p>
                </div>


                {{-- Total Duration --}}
                <div class="rounded-2xl border border-gray-800 bg-[#1B1B1B] p-6">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-400">Total Duration</p>

                        <div class="flex h-10 w-10 items-center justify-center
                                    rounded-xl bg-lime-400/10 text-lime-400">
                            <span class="text-lg">◷</span>
                        </div>
                    </div>

                    <h3 class="mt-4 text-3xl font-bold text-white">
                        {{ $hours }}
                        <span class="text-lg text-lime-400">h</span>
                        {{ $minutes }}
                        <span class="text-lg text-lime-400">m</span>
                    </h3>

                    <p class="mt-2 text-xs text-gray-500">
                        Total time spent running
                    </p>
                </div>


                {{-- Total Calories --}}
                <div class="rounded-2xl border border-gray-800 bg-[#1B1B1B] p-6">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-400">Total Calories</p>

                        <div class="flex h-10 w-10 items-center justify-center
                                    rounded-xl bg-lime-400/10 text-lime-400">
                            <span class="text-lg">♨</span>
                        </div>
                    </div>

                    <h3 class="mt-4 text-3xl font-bold text-white">
                        {{ number_format($totalCalories) }}
                        <span class="text-lg text-lime-400">kcal</span>
                    </h3>

                    <p class="mt-2 text-xs text-gray-500">
                        Estimated energy expenditure
                    </p>
                </div>

            </div>


            {{-- PERFORMANCE --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                {{-- Average Pace --}}
                <div class="rounded-2xl border border-gray-800 bg-[#1B1B1B] p-6">
                    <p class="text-sm text-gray-400">Average Pace</p>

                    <h3 class="mt-3 text-3xl font-bold text-lime-400">
                        {{ $averagePaceFormatted }}
                        <span class="text-base text-gray-400">/km</span>
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Average running pace
                    </p>
                </div>


                {{-- Best Pace --}}
                <div class="rounded-2xl border border-gray-800 bg-[#1B1B1B] p-6">
                    <p class="text-sm text-gray-400">Best Pace</p>

                    <h3 class="mt-3 text-3xl font-bold text-lime-400">
                        {{ $bestPaceFormatted }}
                        <span class="text-base text-gray-400">/km</span>
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Fastest recorded pace
                    </p>
                </div>


                {{-- Longest Run --}}
                <div class="rounded-2xl border border-gray-800 bg-[#1B1B1B] p-6">
                    <p class="text-sm text-gray-400">Longest Run</p>

                    <h3 class="mt-3 text-3xl font-bold text-lime-400">
                        {{ number_format($longestRun, 2) }}
                        <span class="text-base text-gray-400">km</span>
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Your longest running distance
                    </p>
                </div>

            </div>


            {{-- WEEKLY SUMMARY --}}
            <div class="rounded-2xl border border-gray-800 bg-[#1B1B1B] p-6">

                <div class="mb-6">
                    <p class="text-sm font-medium uppercase tracking-wider text-lime-400">
                        THIS WEEK
                    </p>

                    <h2 class="mt-1 text-xl font-bold text-white">
                        Weekly Performance
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

                    <div>
                        <p class="text-sm text-gray-400">
                            Weekly Distance
                        </p>

                        <h3 class="mt-2 text-2xl font-bold text-white">
                            {{ number_format($weeklyDistance, 2) }}
                            <span class="text-lime-400 text-base">km</span>
                        </h3>
                    </div>

                    <div>
                        <p class="text-sm text-gray-400">
                            Running Sessions
                        </p>

                        <h3 class="mt-2 text-2xl font-bold text-white">
                            {{ $weeklyRuns }}
                            <span class="text-lime-400 text-base">runs</span>
                        </h3>
                    </div>

                    <div>
                        <p class="text-sm text-gray-400">
                            Active Running Days
                        </p>

                        <h3 class="mt-2 text-2xl font-bold text-white">
                            {{ $activeRunningDays }}
                            <span class="text-lime-400 text-base">days</span>
                        </h3>
                    </div>

                </div>
            </div>
            {{-- WEEKLY MILEAGE COMPARISON --}}
@php
    $comparisonMax = max(
        $weeklyDistance,
        $previousWeekDistance,
        1
    );

    $currentWeekWidth = ($weeklyDistance / $comparisonMax) * 100;
    $previousWeekWidth = ($previousWeekDistance / $comparisonMax) * 100;
@endphp

<div class="rounded-2xl border border-gray-800 bg-[#1B1B1B] p-6">

    {{-- HEADER --}}
    <div class="mb-6">
        <p class="text-sm font-medium uppercase tracking-wider text-lime-400">
            PERFORMANCE COMPARISON
        </p>

        <h2 class="mt-1 text-xl font-bold text-white">
            Weekly Mileage Comparison
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Compare your running distance with the previous week.
        </p>
    </div>

    {{-- DISTANCE --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">

        {{-- THIS WEEK --}}
        <div class="rounded-xl border border-gray-800 bg-[#222222] p-5">

            <p class="text-sm text-gray-400">
                This Week
            </p>

            <h3 class="mt-2 text-3xl font-bold text-lime-400">
                {{ number_format($weeklyDistance, 2) }}
                <span class="text-base text-gray-400">km</span>
            </h3>

            <p class="mt-2 text-sm text-gray-500">
                {{ $weeklyRuns }} running sessions
            </p>

        </div>

        {{-- LAST WEEK --}}
        <div class="rounded-xl border border-gray-800 bg-[#222222] p-5">

            <p class="text-sm text-gray-400">
                Last Week
            </p>

            <h3 class="mt-2 text-3xl font-bold text-white">
                {{ number_format($previousWeekDistance, 2) }}
                <span class="text-base text-gray-400">km</span>
            </h3>

            <p class="mt-2 text-sm text-gray-500">
                {{ $previousWeekRuns }} running sessions
            </p>

        </div>

    </div>


    {{-- DISTANCE BARS --}}
    <div class="space-y-5">

        {{-- THIS WEEK BAR --}}
        <div>

            <div class="mb-2 flex justify-between text-sm">

                <span class="text-gray-300">
                    This Week
                </span>

                <span class="font-medium text-lime-400">
                    {{ number_format($weeklyDistance, 2) }} km
                </span>

            </div>

            <div class="h-3 w-full rounded-full bg-gray-800 overflow-hidden">

                <div
                    class="h-full rounded-full bg-lime-400 transition-all duration-500"
                    style="width: {{ $currentWeekWidth }}%">
                </div>

            </div>

        </div>


        {{-- LAST WEEK BAR --}}
        <div>

            <div class="mb-2 flex justify-between text-sm">

                <span class="text-gray-300">
                    Last Week
                </span>

                <span class="font-medium text-gray-400">
                    {{ number_format($previousWeekDistance, 2) }} km
                </span>

            </div>

            <div class="h-3 w-full rounded-full bg-gray-800 overflow-hidden">

                <div
                    class="h-full rounded-full bg-gray-500 transition-all duration-500"
                    style="width: {{ $previousWeekWidth }}%">
                </div>

            </div>

        </div>

    </div>


    {{-- COMPARISON RESULT --}}
    <div class="mt-6 rounded-xl border border-gray-800 bg-[#222222] p-5">

        <div class="flex items-center gap-3">

            {{-- STATUS ICON --}}
            <div class="flex h-11 w-11 items-center justify-center rounded-xl
                @if($weeklyComparisonStatus === 'increased')
                    bg-lime-400/10 text-lime-400
                @elseif($weeklyComparisonStatus === 'decreased')
                    bg-red-400/10 text-red-400
                @else
                    bg-gray-700/40 text-gray-300
                @endif">

                @if($weeklyComparisonStatus === 'increased')
                    <span class="text-xl">↗</span>
                @elseif($weeklyComparisonStatus === 'decreased')
                    <span class="text-xl">↘</span>
                @else
                    <span class="text-xl">＝</span>
                @endif

            </div>


            {{-- COMPARISON TEXT --}}
            <div>

                <p class="text-sm text-gray-400">
                    Weekly Mileage Change
                </p>

                <h3 class="text-xl font-bold
                    @if($weeklyComparisonStatus === 'increased')
                        text-lime-400
                    @elseif($weeklyComparisonStatus === 'decreased')
                        text-red-400
                    @else
                        text-gray-300
                    @endif">

                    @if($previousWeekDistance > 0)

                        @if($weeklyComparisonStatus === 'increased')
                            +{{ number_format($weeklyDistanceChange, 1) }}%
                        @elseif($weeklyComparisonStatus === 'decreased')
                            {{ number_format($weeklyDistanceChange, 1) }}%
                        @else
                            0.0%
                        @endif

                    @else

                        New Weekly Mileage

                    @endif

                </h3>

            </div>

        </div>


        {{-- AUTOMATIC DESCRIPTION --}}
        <p class="mt-4 text-sm leading-6 text-gray-400">

            @if($previousWeekDistance == 0 && $weeklyDistance == 0)

                No running distance recorded for this week or last week.

            @elseif($previousWeekDistance == 0 && $weeklyDistance > 0)

                You have started recording your mileage this week.
                There is no mileage from last week available for comparison yet.

            @elseif($weeklyComparisonStatus === 'increased')

                Your running distance increased by
                {{ number_format($weeklyDistanceChange, 1) }}%
                compared to last week. Keep building your mileage gradually
                and allow enough time for recovery.

            @elseif($weeklyComparisonStatus === 'decreased')

                Your running distance decreased by
                {{ number_format(abs($weeklyDistanceChange), 1) }}%
                compared to last week. Remember that recovery and rest
                are also important parts of training.

            @else

                Your running distance remained the same as last week.
                Keep maintaining your running consistency.

            @endif

        </p>

    </div>

</div>
{{-- ========================================= --}}
{{-- MONTHLY RUNNING CONSISTENCY --}}
{{-- ========================================= --}}

@php
    $firstDayOfMonth = Carbon\Carbon::now()->startOfMonth();

    // Monday = 0, Sunday = 6
    $calendarOffset = ($firstDayOfMonth->dayOfWeek + 6) % 7;

    $calendarMaxDistance = max(
        collect($monthlyCalendar)->max('distance'),
        1
    );
@endphp

<div class="rounded-2xl border border-gray-800 bg-[#1B1B1B] p-6 mt-8">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

        <div>
            <p class="text-sm font-medium uppercase tracking-wider text-lime-400">
                ACTIVITY TRACKER
            </p>

            <h2 class="text-xl font-bold text-white mt-1">
                Monthly Running Consistency
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Your running activity throughout the month.
            </p>
        </div>

        <div class="rounded-xl border border-gray-800 bg-[#222222] px-4 py-3">
            <p class="text-sm text-gray-400">
                Month
            </p>

            <p class="text-lg font-semibold text-lime-400">
                {{ $monthName }}
            </p>
        </div>

    </div>


    {{-- MONTHLY SUMMARY --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

        {{-- MONTHLY DISTANCE --}}
        <div class="rounded-xl bg-[#222222] border border-gray-800 p-4">

            <p class="text-xs text-gray-500 uppercase tracking-wide">
                Distance
            </p>

            <h3 class="text-2xl font-bold text-lime-400 mt-2">
                {{ number_format($monthlyDistance, 2) }}
            </h3>

            <p class="text-sm text-gray-400">
                km this month
            </p>

        </div>


        {{-- TOTAL RUNS --}}
        <div class="rounded-xl bg-[#222222] border border-gray-800 p-4">

            <p class="text-xs text-gray-500 uppercase tracking-wide">
                Total Runs
            </p>

            <h3 class="text-2xl font-bold text-white mt-2">
                {{ $monthlyRuns }}
            </h3>

            <p class="text-sm text-gray-400">
                sessions
            </p>

        </div>


        {{-- ACTIVE DAYS --}}
        <div class="rounded-xl bg-[#222222] border border-gray-800 p-4">

            <p class="text-xs text-gray-500 uppercase tracking-wide">
                Active Days
            </p>

            <h3 class="text-2xl font-bold text-white mt-2">
                {{ $monthlyActiveDays }}
            </h3>

            <p class="text-sm text-gray-400">
                running days
            </p>

        </div>


        {{-- CONSISTENCY --}}
        <div class="rounded-xl bg-[#222222] border border-gray-800 p-4">

            <p class="text-xs text-gray-500 uppercase tracking-wide">
                Consistency
            </p>

            <h3 class="text-2xl font-bold text-lime-400 mt-2">
                {{ number_format($monthlyConsistencyPercent, 1) }}%
            </h3>

            <p class="text-sm text-gray-400">
                active days / month
            </p>

        </div>

    </div>


    {{-- CONSISTENCY PROGRESS --}}
    <div class="mb-8">

        <div class="flex justify-between items-center mb-2">

            <p class="text-sm text-gray-300">
                Monthly Activity Progress
            </p>

            <p class="text-sm font-semibold text-lime-400">
                {{ $monthlyActiveDays }} / {{ $daysInMonth }} days
            </p>

        </div>

        <div class="w-full h-3 rounded-full bg-gray-800 overflow-hidden">

            <div
                class="h-full rounded-full bg-lime-400 transition-all duration-500"
                style="width: {{ $monthlyConsistencyPercent }}%">
            </div>

        </div>

    </div>


    {{-- CALENDAR --}}
    <div class="rounded-xl border border-gray-800 bg-[#222222] p-4 sm:p-5">

        {{-- WEEKDAY --}}
        <div class="grid grid-cols-7 gap-2 mb-3 text-center">

            @foreach(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $weekday)

                <div class="text-xs sm:text-sm font-medium text-gray-500 py-2">
                    {{ $weekday }}
                </div>

            @endforeach

        </div>


        {{-- CALENDAR DAYS --}}
        <div class="grid grid-cols-7 gap-2">

            {{-- EMPTY DAYS BEFORE MONTH START --}}
            @for($i = 0; $i < $calendarOffset; $i++)

                <div class="min-h-[65px] sm:min-h-[85px] rounded-lg bg-[#1B1B1B]">
                </div>

            @endfor


            {{-- DAYS OF MONTH --}}
            @foreach($monthlyCalendar as $calendarDay)

                <div
                    class="min-h-[65px] sm:min-h-[85px] rounded-lg border p-2 flex flex-col justify-between transition duration-200

                    @if($calendarDay['hasRun'])
                        bg-lime-400/10 border-lime-400/40 hover:bg-lime-400/20
                    @else
                        bg-[#1B1B1B] border-gray-800 hover:border-gray-700
                    @endif
                    "
                >

                    {{-- DAY NUMBER --}}
                    <span
                        class="text-xs sm:text-sm font-medium

                        @if($calendarDay['hasRun'])
                            text-lime-400
                        @else
                            text-gray-500
                        @endif
                        "
                    >
                        {{ $calendarDay['day'] }}
                    </span>


                    {{-- DISTANCE --}}
                    @if($calendarDay['hasRun'])

                        <div class="mt-2">

                            <span class="text-[10px] sm:text-xs font-bold text-lime-400">
                                {{ number_format($calendarDay['distance'], 1) }}
                            </span>

                            <span class="text-[9px] sm:text-[10px] text-gray-500">
                                km
                            </span>

                        </div>

                        {{-- ACTIVITY DOT --}}
                        <div class="flex gap-1 mt-1">

                            <span class="w-1.5 h-1.5 rounded-full bg-lime-400"></span>

                        </div>

                    @endif

                </div>

            @endforeach

        </div>


        {{-- LEGEND --}}
        <div class="flex items-center justify-center gap-2 mt-5">

            <div class="w-3 h-3 rounded-sm bg-lime-400"></div>

            <span class="text-xs text-gray-400">
                Running activity recorded
            </span>

        </div>

    </div>


    {{-- MONTHLY INSIGHT --}}
    <div class="mt-6 rounded-xl border border-gray-800 bg-[#222222] p-5">

        <div class="flex items-center gap-3">

            <div class="h-10 w-10 rounded-xl bg-lime-400/10 flex items-center justify-center text-lime-400">
                <span class="text-lg">✦</span>
            </div>

            <div>

                <p class="text-sm text-gray-400">
                    Monthly Consistency Insight
                </p>

                <h3 class="text-lg font-semibold text-white">
                    {{ $monthlyActiveDays }} active days this month
                </h3>

            </div>

        </div>

        <p class="text-sm text-gray-400 leading-6 mt-4">

            @if($monthlyActiveDays == 0)

                You haven't recorded any running activities this month.
                Start your running journey and build your consistency gradually.

            @elseif($monthlyConsistencyPercent < 10)

                You have started recording your running activities this month.
                Keep building your routine one run at a time.

            @elseif($monthlyConsistencyPercent < 30)

                You're building your running consistency.
                Keep maintaining a regular schedule and allow enough recovery between sessions.

            @elseif($monthlyConsistencyPercent < 50)

                You're becoming more consistent with your running.
                Continue maintaining a balanced training routine.

            @else

                Excellent consistency! You have been active on
                {{ $monthlyActiveDays }} days this month.
                Keep balancing training, recovery, and rest.

            @endif

        </p>

    </div>

</div>


{{-- WEEKLY PERFORMANCE SUMMARY --}}
<div class="runlog-card mb-8 p-6">
    
    <div class="mb-5">
        <p class="text-xs font-semibold uppercase tracking-[2px] text-[#A3E635]">
            WEEKLY OVERVIEW
        </p>

        <h3 class="mt-1 text-xl font-bold text-white">
            Your Running Progress
        </h3>

        <p class="mt-1 text-sm text-gray-400">
            Ringkasan aktivitas lari minggu ini.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        {{-- WEEKLY DISTANCE --}}
        <div class="rounded-xl bg-[#111111] p-5">
            <p class="text-sm text-gray-400">
                Weekly Distance
            </p>

            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-bold text-[#A3E635]">
                    {{ number_format($weeklyDistance, 2) }}
                </span>

                <span class="text-sm text-gray-500">
                    km
                </span>
            </div>
        </div>

        {{-- TOTAL RUNS --}}
        <div class="rounded-xl bg-[#111111] p-5">
            <p class="text-sm text-gray-400">
                Total Runs
            </p>

            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-bold text-white">
                    {{ $weeklyRuns }}
                </span>

                <span class="text-sm text-gray-500">
                    sessions
                </span>
            </div>
        </div>

        {{-- ACTIVE DAYS --}}
        <div class="rounded-xl bg-[#111111] p-5">
            <p class="text-sm text-gray-400">
                Active Running Days
            </p>

            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-bold text-white">
                    {{ $activeRunningDays }}
                </span>

                <span class="text-sm text-gray-500">
                    days
                </span>
            </div>
        </div>

    </div>

    {{-- WEEKLY INSIGHT --}}
    <div class="mt-5 rounded-xl border border-[#2B3820] bg-[#161D12] p-4">

        <div class="flex items-start gap-3">

            <div class="text-xl">
                💡
            </div>

            <div>
                <p class="text-sm font-semibold text-[#A3E635]">
                    Weekly Insight
                </p>

                <p class="mt-1 text-sm leading-relaxed text-gray-300">
                    {{ $trainingInsight }}
                </p>
            </div>

        </div>

    </div>

</div>

{{-- ========================================= --}}
{{-- PACE PROGRESS ANALYSIS --}}
{{-- ========================================= --}}

@php
    $paceCollection = collect($paceChart);

    $paceValues = $paceCollection->pluck('paceSeconds');

    $fastestChartPace = $paceValues->min() ?? 0;
    $slowestChartPace = $paceValues->max() ?? 0;

    $paceRange = max($slowestChartPace - $fastestChartPace, 1);
@endphp

<div class="rounded-2xl border border-gray-800 bg-[#1B1B1B] p-6 mt-8">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

        <div>
            <p class="text-sm font-medium uppercase tracking-wider text-lime-400">
                PERFORMANCE ANALYTICS
            </p>

            <h2 class="text-xl font-bold text-white mt-1">
                Pace Progress Analysis
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Track how your running pace changes over time.
            </p>
        </div>

        <div class="rounded-xl bg-[#222222] border border-gray-800 px-4 py-3">

            <p class="text-xs text-gray-500">
                Recorded Sessions
            </p>

            <p class="text-lg font-bold text-lime-400">
                {{ count($paceChart) }} Runs
            </p>

        </div>

    </div>


    {{-- PACE TREND --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

        {{-- FASTEST PACE --}}
        <div class="rounded-xl bg-[#222222] border border-gray-800 p-4">

            <p class="text-sm text-gray-400">
                Fastest Pace
            </p>

            <h3 class="text-2xl font-bold text-lime-400 mt-2">
                {{ $bestPaceFormatted }}
            </h3>

            <p class="text-xs text-gray-500 mt-1">
                min/km
            </p>

        </div>


        {{-- AVERAGE PACE --}}
        <div class="rounded-xl bg-[#222222] border border-gray-800 p-4">

            <p class="text-sm text-gray-400">
                Average Pace
            </p>

            <h3 class="text-2xl font-bold text-white mt-2">
                {{ $averagePaceFormatted }}
            </h3>

            <p class="text-xs text-gray-500 mt-1">
                min/km overall
            </p>

        </div>


        {{-- TREND --}}
        <div class="rounded-xl bg-[#222222] border border-gray-800 p-4">

            <p class="text-sm text-gray-400">
                Pace Trend
            </p>

            <h3 class="text-2xl font-bold mt-2

                @if($paceTrend == 'improved')
                    text-lime-400
                @elseif($paceTrend == 'slower')
                    text-red-400
                @else
                    text-gray-300
                @endif
            ">

                @if($paceTrend == 'improved')
                    ↑ Improving
                @elseif($paceTrend == 'slower')
                    ↓ Slower
                @elseif($paceTrend == 'stable')
                    → Stable
                @else
                    -- 
                @endif

            </h3>

            <p class="text-xs text-gray-500 mt-1">
                @if($paceTrend == 'improved')
                    Pace is getting faster
                @elseif($paceTrend == 'slower')
                    Pace is getting slower
                @elseif($paceTrend == 'stable')
                    Pace remains consistent
                @else
                    Need more running data
                @endif
            </p>

        </div>

    </div>


    {{-- PACE CHART --}}
    <div class="rounded-xl border border-gray-800 bg-[#222222] p-4 sm:p-5">

        <div class="flex justify-between items-center mb-5">

            <div>
                <h3 class="text-sm font-semibold text-white">
                    Running Pace History
                </h3>

                <p class="text-xs text-gray-500 mt-1">
                    Lower pace value means faster running
                </p>
            </div>

            <span class="text-xs text-lime-400">
                min/km
            </span>

        </div>


        @if(count($paceChart) > 0)

            {{-- CHART --}}
            <div class="overflow-x-auto">

                <div class="flex items-end gap-3 min-w-max h-[260px] pt-5 pb-2">

                    @foreach($paceChart as $paceData)

                        @php
                            $paceSeconds = $paceData['paceSeconds'];

                            if ($slowestChartPace == $fastestChartPace) {
                                $barHeight = 150;
                            } else {
                                $barHeight = 70 + (
                                    ($slowestChartPace - $paceSeconds)
                                    / $paceRange
                                ) * 150;
                            }

                            $paceMinutes = intdiv($paceSeconds, 60);
                            $paceRemainingSeconds = $paceSeconds % 60;
                        @endphp

                        <div class="flex flex-col items-center justify-end h-full w-16 sm:w-20">

                            {{-- PACE LABEL --}}
                            <span class="text-[10px] sm:text-xs font-semibold text-lime-400 mb-2 text-center">

                                {{ $paceMinutes }}:{{ str_pad($paceRemainingSeconds, 2, '0', STR_PAD_LEFT) }}

                            </span>


                            {{-- BAR --}}
                            <div
                                class="w-8 sm:w-10 rounded-t-lg bg-lime-400 hover:bg-lime-300 transition duration-200 shadow-[0_0_12px_rgba(163,230,53,0.15)]"
                                style="height: {{ $barHeight }}px"
                            >
                            </div>


                            {{-- DATE --}}
                            <span class="text-[10px] sm:text-xs text-gray-500 mt-3 whitespace-nowrap">
                                {{ $paceData['date'] }}
                            </span>

                        </div>

                    @endforeach

                </div>

            </div>


            {{-- LEGEND --}}
            <div class="flex items-center justify-center gap-2 mt-4">

                <div class="w-3 h-3 rounded-sm bg-lime-400"></div>

                <span class="text-xs text-gray-500">
                    Recorded running pace
                </span>

            </div>


        @else

            {{-- EMPTY STATE --}}
            <div class="py-16 text-center">

                <div class="text-4xl mb-4">
                    🏃
                </div>

                <h3 class="text-lg font-semibold text-white">
                    No Pace Data Yet
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Record running activities with valid pace data
                    to see your performance progress.
                </p>

            </div>

        @endif

    </div>


    {{-- PACE INSIGHT --}}
    <div class="mt-6 rounded-xl border border-gray-800 bg-[#222222] p-5">

        <div class="flex items-center gap-3">

            <div class="h-10 w-10 rounded-xl bg-lime-400/10 flex items-center justify-center text-lime-400">
                <span class="text-lg">↗</span>
            </div>

            <div>
                <p class="text-sm text-gray-400">
                    Pace Performance Insight
                </p>

                <h3 class="text-lg font-semibold text-white">
                    @if($paceTrend == 'improved')
                        Your pace is improving
                    @elseif($paceTrend == 'slower')
                        Pace variation detected
                    @elseif($paceTrend == 'stable')
                        Your pace is stable
                    @else
                        Keep recording your runs
                    @endif
                </h3>
            </div>

        </div>


        <p class="text-sm text-gray-400 leading-6 mt-4">

            @if($paceTrend == 'improved')

                Your latest running pace is faster than your earlier recorded pace.
                Keep training progressively and maintain sufficient recovery.

            @elseif($paceTrend == 'slower')

                Your latest pace is slower than your earlier recorded pace.
                This can be affected by fatigue, terrain, weather, or training intensity.
                Remember to prioritize recovery.

            @elseif($paceTrend == 'stable')

                Your running pace is relatively stable across your recorded sessions.
                Maintain your routine and gradually develop your endurance.

            @else

                Record at least two running sessions with valid pace data
                to start analyzing your pace performance.

            @endif

        </p>

    </div>

</div>
            {{-- 6 WEEKS CHART --}}
            <div class="rounded-2xl border border-gray-800 bg-[#1B1B1B] p-6">

                <div class="mb-6">
                    <p class="text-sm font-medium uppercase tracking-wider text-lime-400">
                        DISTANCE ANALYTICS
                    </p>

                    <h2 class="mt-1 text-xl font-bold text-white">
                        Weekly Mileage
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Running distance over the last 6 weeks
                    </p>
                </div>


                <div class="flex h-64 items-end justify-between gap-3
                            border-b border-gray-700 pb-2">

                    @foreach ($weeklyChart as $week)

                        @php
                            $barHeight = ($week['distance'] / $maxWeeklyDistance) * 180;
                        @endphp

                        <div class="flex flex-1 flex-col items-center justify-end h-full">

                            <span class="mb-2 text-xs font-medium text-gray-300">
                                {{ number_format($week['distance'], 1) }}
                            </span>

                            <div class="flex w-full max-w-[48px] items-end justify-center flex-1">

                                <div
                                    class="w-full rounded-t-lg bg-lime-400
                                           hover:bg-lime-300 transition-all duration-300"
                                    style="height: {{ max($barHeight, 4) }}px;"
                                    title="{{ number_format($week['distance'], 2) }} km">
                                </div>

                            </div>

                            <span class="mt-3 text-xs text-gray-500 whitespace-nowrap">
                                {{ $week['week'] }}
                            </span>

                        </div>

                    @endforeach

                </div>

                <div class="mt-4 flex items-center gap-2 text-xs text-gray-500">
                    <span class="h-3 w-3 rounded-sm bg-lime-400"></span>
                    Weekly Distance (km)
                </div>

            </div>


            {{-- TRAINING TYPE --}}
            <div class="rounded-2xl border border-gray-800 bg-[#1B1B1B] p-6">

                <div class="mb-6">
                    <p class="text-sm font-medium uppercase tracking-wider text-lime-400">
                        TRAINING ANALYTICS
                    </p>

                    <h2 class="mt-1 text-xl font-bold text-white">
                        Training Distribution
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Distribution of your running sessions by training type
                    </p>
                </div>


                @forelse ($trainingTypeStats as $type => $stats)

                    @php
                        $percentage = ($stats['count'] / $totalTypeCount) * 100;
                    @endphp

                    <div class="mb-5">

                        <div class="mb-2 flex items-center justify-between">

                            <span class="text-sm font-medium text-white">
                                {{ $type }}
                            </span>

                            <span class="text-sm text-gray-400">
                                {{ $stats['count'] }} sessions
                                ({{ number_format($percentage, 1) }}%)
                            </span>

                        </div>


                        <div class="h-3 overflow-hidden rounded-full bg-gray-800">

                            <div
                                class="h-full rounded-full bg-lime-400 transition-all duration-500"
                                style="width: {{ $percentage }}%">
                            </div>

                        </div>


                        <p class="mt-2 text-xs text-gray-500">
                            Total distance:
                            {{ number_format($stats['distance'], 2) }} km
                        </p>

                    </div>

                @empty

                    <div class="py-8 text-center text-gray-500">
                        No training data available.
                    </div>

                @endforelse

            </div>

{{-- ========================================= --}}
{{-- TRAINING TYPE DISTRIBUTION --}}
{{-- ========================================= --}}

@php
    $typeTotalRuns = $trainingTypeStats->sum('count');
    $typeTotalDistance = $trainingTypeStats->sum('distance');
@endphp

<div class="rounded-2xl border border-gray-800 bg-[#1B1B1B] p-6 mt-8">

    {{-- HEADER --}}
    <div class="mb-6">
        <p class="text-sm font-medium uppercase tracking-wider text-lime-400">
            TRAINING ANALYTICS
        </p>

        <h2 class="text-xl font-bold text-white mt-1">
            Training Type Distribution
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Analyze your training composition and running volume.
        </p>
    </div>

    {{-- SUMMARY --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">

        <div class="rounded-xl border border-gray-800 bg-[#222222] p-4">
            <p class="text-sm text-gray-400">
                Total Training Sessions
            </p>

            <h3 class="text-2xl font-bold text-lime-400 mt-2">
                {{ $typeTotalRuns }}
            </h3>

            <p class="text-xs text-gray-500 mt-1">
                Recorded sessions
            </p>
        </div>

        <div class="rounded-xl border border-gray-800 bg-[#222222] p-4">
            <p class="text-sm text-gray-400">
                Total Training Distance
            </p>

            <h3 class="text-2xl font-bold text-white mt-2">
                {{ number_format($typeTotalDistance, 2) }} km
            </h3>

            <p class="text-xs text-gray-500 mt-1">
                Across all training types
            </p>
        </div>

    </div>

    {{-- DISTRIBUTION --}}
    <div class="rounded-xl border border-gray-800 bg-[#222222] p-5">

        <h3 class="text-sm font-semibold text-white mb-5">
            Training Breakdown
        </h3>

        @forelse($trainingTypeStats as $type => $stats)

            @php
                $percentage = $typeTotalRuns > 0
                    ? ($stats['count'] / $typeTotalRuns) * 100
                    : 0;

                $distancePercentage = $typeTotalDistance > 0
                    ? ($stats['distance'] / $typeTotalDistance) * 100
                    : 0;
            @endphp

            <div class="mb-6 last:mb-0">

                {{-- TYPE HEADER --}}
                <div class="flex justify-between items-center mb-2 gap-3">

                    <div>
                        <p class="text-sm font-semibold text-white">
                            {{ ucwords(str_replace('_', ' ', $type)) }}
                        </p>

                        <p class="text-xs text-gray-500 mt-1">
                            {{ $stats['count'] }} sessions
                            ·
                            {{ number_format($stats['distance'], 2) }} km
                        </p>
                    </div>

                    <div class="text-right shrink-0">
                        <p class="text-sm font-bold text-lime-400">
                            {{ number_format($percentage, 1) }}%
                        </p>

                        <p class="text-xs text-gray-500">
                            of sessions
                        </p>
                    </div>

                </div>

                {{-- SESSION PROGRESS --}}
                <div class="w-full h-2.5 rounded-full bg-gray-800 overflow-hidden">

                    <div
                        class="h-full rounded-full bg-lime-400 transition-all duration-500"
                        style="width: {{ $percentage }}%">
                    </div>

                </div>

                {{-- DISTANCE PROGRESS --}}
                <div class="flex justify-between items-center mt-2">

                    <p class="text-xs text-gray-500">
                        Distance contribution
                    </p>

                    <p class="text-xs text-gray-400">
                        {{ number_format($distancePercentage, 1) }}%
                    </p>

                </div>

            </div>

        @empty

            <div class="text-center py-10">

                <p class="text-gray-400">
                    No training data available yet.
                </p>

                <p class="text-xs text-gray-500 mt-2">
                    Record your running activities to see the distribution.
                </p>

            </div>

        @endforelse

    </div>

    {{-- INSIGHT --}}
    <div class="mt-6 rounded-xl border border-gray-800 bg-[#222222] p-5">

        <div class="flex items-center gap-3">

            <div class="w-10 h-10 rounded-xl bg-lime-400/10 flex items-center justify-center text-lime-400">
                <span class="text-lg">✦</span>
            </div>

            <div>
                <p class="text-sm text-gray-400">
                    Training Mix Insight
                </p>

                <h3 class="text-lg font-semibold text-white">
                    Your training composition
                </h3>
            </div>

        </div>

        <p class="text-sm text-gray-400 leading-6 mt-4">

            @if($typeTotalRuns == 0)

                Start recording your runs to analyze your training composition.

            @else

                You have recorded {{ $typeTotalRuns }} training sessions
                with a total distance of
                {{ number_format($typeTotalDistance, 2) }} km.
                Review your training types and maintain a balanced running routine
                with adequate recovery.

            @endif

        </p>

    </div>

</div>
{{-- SMART TRAINING RECOMMENDATIONS --}}

<div class="bg-[#1B1B1B] border border-white/5 rounded-2xl p-6 mb-6">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-6">

        <div>
            <p class="text-xs font-semibold text-[#A3E635] tracking-widest uppercase">
                Smart Training
            </p>

            <h2 class="text-xl font-bold text-white mt-1">
                Recommended Next Workout
            </h2>
        </div>

        <div class="bg-[#A3E635]/10 p-3 rounded-xl">
            <span class="text-2xl">🏃</span>
        </div>

    </div>

    {{-- WORKOUT RECOMMENDATION --}}
    <div class="bg-[#111111] border border-[#A3E635]/20 rounded-xl p-5">

        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">

            <span class="bg-[#A3E635] text-black text-xs font-bold px-3 py-1 rounded-full">
                {{ $recommendedType }}
            </span>

            <span class="text-xs text-gray-400">
                {{ $trainingFrequencyStatus }}
            </span>

        </div>

        <h3 class="text-2xl font-bold text-white mb-2">
            {{ $recommendedWorkout }}
        </h3>

        <div class="flex items-baseline gap-2 mb-5">

            <span class="text-4xl font-extrabold text-[#A3E635]">
                {{ $recommendedDistance }}
            </span>

            <span class="text-gray-400 text-sm">
                KM
            </span>

        </div>

        {{-- REASON --}}
        <div class="mb-5">

            <h4 class="text-sm font-semibold text-white mb-2">
                Why this workout?
            </h4>

            <p class="text-sm text-gray-400 leading-relaxed">
                {{ $recommendedReason }}
            </p>

        </div>

        {{-- RECOVERY --}}
        <div class="bg-white/5 rounded-xl p-4">

            <div class="flex items-center gap-2 mb-2">

                <span>💡</span>

                <p class="text-sm font-semibold text-[#A3E635]">
                    Recovery Reminder
                </p>

            </div>

            <p class="text-sm text-gray-400 leading-relaxed">
                {{ $recoveryMessage }}
            </p>

        </div>

    </div>

</div>
{{-- TRAINING LOAD STATUS --}}

<div class="runlog-card p-6 mb-6">

    {{-- HEADER --}}
    <div class="flex justify-between items-start mb-6">

        <div>
            <p class="text-xs font-semibold text-[#A3E635] tracking-widest uppercase">
                Training Analytics
            </p>

            <h2 class="text-xl font-bold text-white mt-1">
                Weekly Training Load
            </h2>
        </div>

        <div class="bg-[#A3E635]/10 p-3 rounded-xl">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-6 h-6 text-[#A3E635]"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M13 10V3L4 14h7v7l9-11h-7z"/>

            </svg>
        </div>

    </div>

    {{-- STATUS --}}
    <div class="mb-6">

        <div class="flex flex-wrap justify-between items-center gap-3 mb-3">

           <span class="text-3xl font-extrabold text-[#A3E635] tracking-tight">
    {{ $trainingLoadStatus }}
</span>

            <span class="text-sm text-gray-400">
                {{ $weeklyRuns }} {{ Str::plural('session', $weeklyRuns) }} this week
            </span>

        </div>

        <p class="text-sm text-gray-400 leading-relaxed">
            {{ $trainingLoadDescription }}
        </p>

    </div>

    {{-- LOAD LEVEL INDICATOR --}}
    <div class="mb-6">

        <div class="flex justify-between text-xs text-gray-500 mb-2">
            <span>Activity Level</span>
            <span>{{ $trainingLoadLevel }}/4</span>
        </div>

        <div class="grid grid-cols-4 gap-2">

            @for ($i = 1; $i <= 4; $i++)

                <div class="h-2 rounded-full
                    {{ $trainingLoadLevel >= $i
                        ? 'bg-[#A3E635]'
                        : 'bg-[#333333]' }}">
                </div>

            @endfor

        </div>

    </div>

    {{-- WEEKLY SUMMARY --}}
    <div class="grid grid-cols-2 gap-4">

<div class="rounded-xl border border-[#292929] bg-[#111111] p-4 transition-colors duration-300 hover:border-[#A3E635]/30">

            <p class="text-xs text-gray-500 mb-2">
                Weekly Distance
            </p>

            <div class="flex items-baseline gap-1">

                <span class="text-2xl font-bold text-white">
                    {{ number_format($weeklyDistance, 2) }}
                </span>

                <span class="text-xs text-gray-500">
                    km
                </span>

            </div>

        </div>

<div class="rounded-xl border border-[#292929] bg-[#111111] p-4 transition-colors duration-300 hover:border-[#A3E635]/30">

            <p class="text-xs text-gray-500 mb-2">
                Active Days
            </p>

            <div class="flex items-baseline gap-1">

                <span class="text-2xl font-bold text-white">
                    {{ $activeRunningDays }}
                </span>

                <span class="text-xs text-gray-500">
                    days
                </span>

            </div>

        </div>

    </div>

</div>

{{-- RUNNING PERFORMANCE SCORE --}}

<div class="runlog-card mb-6 p-6">
    
    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-6">

        <div>
            <p class="text-xs text-[#A3E635] font-semibold tracking-widest uppercase">
                Performance Analytics
            </p>

            <h2 class="text-xl font-bold text-white mt-1">
                Running Performance Score
            </h2>
        </div>

        <div class="bg-[#A3E635]/10 p-3 rounded-xl">
            <span class="text-2xl">🏆</span>
        </div>

    </div>

    {{-- MAIN SCORE --}}
    <div class="bg-[#111111] rounded-2xl p-6 mb-6">

        <div class="flex flex-col sm:flex-row items-center gap-6">

            {{-- SCORE CIRCLE --}}
            <div class="relative w-36 h-36 flex-shrink-0">

                <div
                    class="w-36 h-36 rounded-full flex items-center justify-center"
                    style="background: conic-gradient(#A3E635 0deg {{ $performanceScore * 3.6 }}deg, #333333 {{ $performanceScore * 3.6 }}deg 360deg);"                >

                    <div class="w-28 h-28 rounded-full bg-[#111111] flex flex-col items-center justify-center">

                        <span class="text-4xl font-extrabold text-white">
                            {{ $performanceScore }}
                        </span>

                        <span class="text-xs text-gray-500">
                            / 100
                        </span>

                    </div>

                </div>

            </div>

            {{-- SCORE DESCRIPTION --}}
            <div class="text-center sm:text-left">

                <span class="inline-block bg-[#A3E635]/10 text-[#A3E635] px-3 py-1 rounded-full text-xs font-semibold mb-3">
                    {{ $performanceStatus }}
                </span>

                <h3 class="text-xl font-bold text-white mb-2">
                    Your Running Performance
                </h3>

                <p class="text-sm text-gray-400 leading-relaxed">
                    {{ $performanceMessage }}
                </p>

            </div>

        </div>

    </div>

    @php
    if ($performanceScore >= 80) {
        $performanceColor = '#A3E635';
        $performanceLabel = 'Excellent Performance';
    } elseif ($performanceScore >= 60) {
        $performanceColor = '#3B82F6';
        $performanceLabel = 'Good Progress';
    } elseif ($performanceScore >= 40) {
        $performanceColor = '#F59E0B';
        $performanceLabel = 'Keep Improving';
    } else {
        $performanceColor = '#EF4444';
        $performanceLabel = 'Getting Started';
    }
@endphp

{{-- PERFORMANCE SCORE RING --}}
<div class="mb-8 flex flex-col items-center justify-center rounded-2xl bg-[#111111] p-6 sm:flex-row sm:gap-10">

    {{-- SCORE RING --}}
    <div class="relative flex h-44 w-44 shrink-0 items-center justify-center rounded-full"
    style="background: conic-gradient({{ $performanceColor }} {{ $performanceScore }}%, #292929 {{ $performanceScore }}%);"
        {{-- INNER CIRCLE --}}
        <div class="flex h-36 w-36 flex-col items-center justify-center rounded-full bg-[#111111]">

            <span class="text-5xl font-bold"
                style="color: {{ $performanceColor }};">
            {{ $performanceScore }}
            </span>

            <span class="mt-1 text-xs tracking-widest text-gray-500">
                PERFORMANCE SCORE
            </span>

            <span class="text-sm text-gray-400">
                / 100
            </span>

        </div>
    </div>

    {{-- SCORE INFORMATION --}}
    <div class="mt-6 text-center sm:mt-0 sm:text-left">

       <p class="text-xs font-semibold uppercase tracking-[2px]"
   style="color: {{ $performanceColor }};">
    PERFORMANCE LEVEL
</p>

        <h3 class="mt-2 text-2xl font-bold text-white">
            {{ $performanceStatus }}
        </h3>

        <p class="mt-3 max-w-md text-sm leading-relaxed text-gray-400">
            {{ $performanceMessage }}
        </p>

        {{-- SCORE BADGE --}}
<div class="mt-5 inline-flex items-center gap-2 rounded-full px-4 py-2"
     style="border: 1px solid {{ $performanceColor }}40; background: {{ $performanceColor }}15;">

            <span class="h-2 w-2 rounded-full"
      style="background: {{ $performanceColor }};">
</span>

            <span class="text-sm font-medium"
      style="color: {{ $performanceColor }};">
{{ $performanceLabel }}
            </span>

        </div>

    </div>

</div>


  
{{-- SCORE BREAKDOWN --}}
@php
    $consistencyPercentage = min(($consistencyScore / 40) * 100, 100);
    $volumePercentage = min(($volumeScore / 40) * 100, 100);
    $frequencyPercentage = min(($frequencyScore / 20) * 100, 100);
@endphp

<div class="mt-6 border-t border-[#292929] pt-6">

    <h4 class="mb-5 text-sm font-semibold text-white">
        Score Breakdown
    </h4>

    {{-- CONSISTENCY --}}
    <div class="mb-6">

        <div class="mb-2 flex items-center justify-between">
            <span class="text-sm text-gray-400">
                Consistency
            </span>

            <span class="text-sm font-semibold text-white">
                {{ $consistencyScore }}/40
            </span>
        </div>

        <div class="h-2.5 overflow-hidden rounded-full bg-[#292929]">
            <div
                class="score-progress h-full rounded-full"
                style="
                    --target-width: {{ $consistencyPercentage }}%;
                    background-color: {{ $performanceColor }};
                ">
            </div>
        </div>

    </div>

    {{-- WEEKLY VOLUME --}}
    <div class="mb-6">

        <div class="mb-2 flex items-center justify-between">
            <span class="text-sm text-gray-400">
                Weekly Volume
            </span>

            <span class="text-sm font-semibold text-white">
                {{ $volumeScore }}/40
            </span>
        </div>

        <div class="h-2.5 overflow-hidden rounded-full bg-[#292929]">
            <div
                class="score-progress h-full rounded-full"
                style="
                    --target-width: {{ $volumePercentage }}%;
                    background-color: {{ $performanceColor }};
                ">
            </div>
        </div>

    </div>

    {{-- TRAINING FREQUENCY --}}
    <div class="mb-6">

        <div class="mb-2 flex items-center justify-between">
            <span class="text-sm text-gray-400">
                Training Frequency
            </span>

            <span class="text-sm font-semibold text-white">
                {{ $frequencyScore }}/20
            </span>
        </div>

        <div class="h-2.5 overflow-hidden rounded-full bg-[#292929]">
            <div
                class="score-progress h-full rounded-full"
                style="
                    --target-width: {{ $frequencyPercentage }}%;
                    background-color: {{ $performanceColor }};
                ">
            </div>
        </div>

    </div>

</div>

<style>
    @keyframes scoreBarAnimation {
        from {
            width: 0%;
        }

        to {
            width: var(--target-width);
        }
    }

    .score-progress {
        width: 0%;
        animation: scoreBarAnimation 1.2s ease-out forwards;
    }

    @media (prefers-reduced-motion: reduce) {
        .score-progress {
            animation: none;
            width: var(--target-width);
        }
    }
</style>

            {{-- TRAINING INSIGHT --}}
            <div class="relative overflow-hidden rounded-2xl border border-lime-400/20
                        bg-gradient-to-br from-[#202820] to-[#171717] p-6 sm:p-8">

                <div class="flex flex-col sm:flex-row gap-5">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center
                                rounded-xl bg-lime-400 text-black">
                        </div>

                        <div>

                            <p class="text-sm font-semibold uppercase tracking-wider text-lime-400">
                                RUNLOG AI INSIGHT
                            </p>

                            <h2 class="mt-2 text-xl font-bold text-white">
                                Your Training Summary
                            </h2>

                            <p class="mt-4 leading-7 text-gray-300">
                                {{ $trainingInsight }}
                            </p>

                        </div>

                    </div>

            </div>


           
{{-- RECENT TRAININGS --}}
<div class="runlog-card overflow-hidden mb-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 p-6 border-b border-[#292929]">

        <div>
            <p class="text-xs font-semibold uppercase tracking-[2px] text-[#A3E635]">
                ACTIVITY
            </p>

            <h2 class="mt-1 text-xl font-bold text-white">
                Recent Trainings
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Your latest running activities.
            </p>
        </div>

        <a href="{{ route('trainings.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-[#A3E635] hover:text-lime-300 transition">

            View All Trainings

            <span>→</span>

        </a>

    </div>

{{-- TRAINING LIST --}}
<div class="p-6">

    @forelse ($recentTrainings as $training)

        {{-- ACTIVITY CARD --}}
        <div class="group mb-4 last:mb-0 rounded-xl border border-white/5
                    bg-[#141414] p-5 transition-all duration-300
                    hover:border-[#A3E635]/20 hover:bg-[#181818]">

            {{-- HEADER --}}
            <div class="flex flex-col sm:flex-row sm:items-center
                        sm:justify-between gap-3 mb-5">

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11 items-center justify-center
                                rounded-xl bg-[#A3E635]/10">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5 text-[#A3E635]"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M13 4.5a1.5 1.5 0 1 0 0 3
                                  1.5 1.5 0 0 0 0-3ZM8.5 8.5l3 2.5
                                  3-1 2 2.5m-7-4.5L5 12l-2 1.5
                                  M11.5 11l-2 4-3 1.5m5-5.5 3.5 3
                                  3.5-.5"/>

                        </svg>

                    </div>

                    <div>

                        <h3 class="font-semibold text-white capitalize">
                            {{ $training->training_type }}
                        </h3>

                        <p class="mt-1 text-xs text-gray-500">
                            {{ \Carbon\Carbon::parse($training->training_date)->format('l, d M Y') }}
                        </p>

                    </div>

                </div>

                {{-- BADGE --}}
                <span class="w-fit rounded-full border border-white/10
                                bg-[#1B1B1B] px-3 py-1 text-xs text-gray-400 capitalize">
                    {{ $training->training_type }}
                </span>

            </div>


            {{-- DISTANCE --}}
            <div class="mb-5">

                <p class="text-xs uppercase tracking-wider text-gray-500">
                    Distance
                </p>

                <div class="mt-1 flex items-baseline gap-2">

                    <span class="text-4xl font-extrabold tracking-tight
                                 text-[#A3E635] sm:text-5xl">
                        {{ number_format($training->distance, 2) }}
                    </span>

                    <span class="text-sm font-medium text-gray-500">
                        km
                    </span>

                </div>

            </div>


            {{-- ACTIVITY METRICS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                {{-- DURATION --}}
                <div class="rounded-xl border border-white/5
                            bg-[#1B1B1B] p-4 transition-colors
                            hover:bg-[#202020]">

                    <div class="flex items-center gap-2 mb-2">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-4 w-4 text-gray-500"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <circle cx="12" cy="12" r="9"
                                    stroke-width="1.8"/>

                            <path stroke-linecap="round"
                                  stroke-width="1.8"
                                  d="M12 7v5l3 2"/>

                        </svg>

                        <span class="text-xs text-gray-500">
                            Duration
                        </span>

                    </div>

                    <p class="text-lg font-bold text-white">

                        {{ floor($training->duration / 3600) > 0
                            ? floor($training->duration / 3600) . ':' .
                                sprintf('%02d', floor(($training->duration % 3600) / 60)) . ':' .
                                sprintf('%02d', $training->duration % 60)
                            : floor($training->duration / 60) . ':' .
                                sprintf('%02d', $training->duration % 60) }}

                    </p>

                </div>


                {{-- PACE --}}
                <div class="rounded-xl border border-white/5
                            bg-[#1B1B1B] p-4 transition-colors
                            hover:bg-[#202020]">

                    <div class="flex items-center gap-2 mb-2">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-4 w-4 text-gray-500"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M4 17l5-5 3 3 8-9M15 6h5v5"/>

                        </svg>

                        <span class="text-xs text-gray-500">
                            Average Pace
                        </span>

                    </div>

                    <p class="text-lg font-bold text-white">

                        {{ floor($training->pace / 60) }}:{{ sprintf('%02d', $training->pace % 60) }}

                        <span class="text-xs font-normal text-gray-500">
                            /km
                        </span>

                    </p>

                </div>

            </div>

        </div>

    @empty

        {{-- EMPTY STATE --}}
        <div class="rounded-xl border border-dashed border-[#333333]
                    bg-[#111111] px-6 py-12 text-center">

            <h3 class="text-sm font-semibold text-white">
                No Training Activities Yet
            </h3>

            <p class="mt-2 text-sm text-gray-500">
                Start your first run and your activities will appear here.
            </p>

            <a href="{{ route('trainings.create') }}"
               class="mt-5 inline-flex items-center gap-2 rounded-lg
                        bg-[#A3E635] px-4 py-2.5 text-sm font-bold
                        text-black transition hover:bg-lime-300">

                + Record New Run

            </a>

        </div>

    @endforelse

</div>


      {{-- RUNLOG FOOTER --}}
<footer class="mt-12 border-t border-gray-800">

    <div class="flex flex-col gap-6 sm:flex-row
                sm:items-center sm:justify-between
                py-8">

        {{-- BRAND --}}
        <div>

            <h3 class="text-lg font-black tracking-widest text-white">
                RUN<span class="text-lime-400">LOG</span>
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Running Performance Analytics
            </p>

            <p class="mt-2 text-xs text-gray-600">
                Track your miles. Improve your performance.
            </p>

        </div>

        {{-- NAVIGATION --}}
        <a href="{{ route('dashboard') }}"
           class="inline-flex w-fit items-center gap-3
                  rounded-xl border border-gray-800
                  bg-[#1B1B1B] px-5 py-3
                  text-sm font-medium text-gray-400
                  transition-all duration-300
                  hover:border-lime-400/30
                  hover:bg-lime-400/5
                  hover:text-lime-400">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M15 19l-7-7 7-7"/>

            </svg>

            <span>Back to Dashboard</span>

        </a>

    </div>

</footer>
    
<style>
    /* RUNLOG DASHBOARD POLISH */

    .runlog-card {
        background: #1B1B1B;
        border: 1px solid #292929;
        border-radius: 16px;
        transition: border-color 0.25s ease,
                    transform 0.25s ease;
    }

    .runlog-card:hover {
        border-color: #3A3A3A;
        transform: translateY(-2px);
    }

    .runlog-section-title {
        color: #FFFFFF;
        font-weight: 700;
        letter-spacing: -0.3px;
    }

    .runlog-muted {
        color: #9CA3AF;
    }

    .runlog-divider {
        border-color: #292929;
    }

    @@media (max-width: 640px) {
        .runlog-card:hover {
            transform: none;
        }
    }

    @@media (prefers-reduced-motion: reduce) {
        .runlog-card {
            transition: none;
        }

        .runlog-card:hover {
            transform: none;
        }
    }
</style>

</x-app-layout>
