
<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold text-lime-400">
            Running Schedule
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#111111] py-8">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <p class="text-sm font-medium uppercase tracking-[0.2em] text-lime-400">
                        Training Planner
                    </p>

                    <h1 class="mt-2 text-3xl font-bold text-white">
                        Running Schedule
                    </h1>

                    <p class="mt-2 text-gray-400">
                        Plan your workouts and stay consistent.
                    </p>
                </div>

                <a href="{{ route('schedules.create') }}"
                   class="inline-flex items-center justify-center rounded-xl bg-lime-400 px-5 py-3 font-semibold text-black transition hover:bg-lime-300">
                    + Add Schedule
                </a>
            </div>


            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-lime-500/30 bg-lime-500/10 px-4 py-3 text-lime-400">
                    {{ session('success') }}
                </div>
            @endif


            {{-- STATISTICS --}}
            <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- Total Schedule --}}
                <div class="rounded-2xl border border-gray-800 bg-[#1c1c1c] p-5">
                    <p class="text-sm text-gray-400">
                        Total Schedule
                    </p>

                    <h2 class="mt-3 text-3xl font-bold text-white">
                        {{ $totalSchedules }}
                    </h2>

                    <p class="mt-2 text-xs text-gray-500">
                        All training sessions
                    </p>
                </div>

                {{-- Planned --}}
                <div class="rounded-2xl border border-gray-800 bg-[#1c1c1c] p-5">
                    <p class="text-sm text-gray-400">
                        Planned
                    </p>

                    <h2 class="mt-3 text-3xl font-bold text-lime-400">
                        {{ $plannedSchedules }}
                    </h2>

                    <p class="mt-2 text-xs text-gray-500">
                        Upcoming training sessions
                    </p>
                </div>

                {{-- Completed --}}
                <div class="rounded-2xl border border-gray-800 bg-[#1c1c1c] p-5">
                    <p class="text-sm text-gray-400">
                        Completed
                    </p>

                    <h2 class="mt-3 text-3xl font-bold text-white">
                        {{ $completedSchedules }}
                    </h2>

                    <p class="mt-2 text-xs text-gray-500">
                        Finished training sessions
                    </p>
                </div>

                {{-- Total Distance --}}
                <div class="rounded-2xl border border-gray-800 bg-[#1c1c1c] p-5">
                    <p class="text-sm text-gray-400">
                        Target Distance
                    </p>

                    <h2 class="mt-3 text-3xl font-bold text-lime-400">
                        {{ number_format($totalDistance, 2) }}
                        <span class="text-base font-medium">KM</span>
                    </h2>

                    <p class="mt-2 text-xs text-gray-500">
                        Total planned mileage
                    </p>
                </div>

            </div>


{{-- WEEKLY MILEAGE ANALYTICS --}}
<div class="mb-8 rounded-2xl border border-gray-800 bg-[#1c1c1c] p-6">

    {{-- Header --}}
    <div class="mb-6">
        <p class="text-sm font-medium uppercase tracking-widest text-lime-400">
            Weekly Performance
        </p>

        <h2 class="mt-1 text-2xl font-bold text-white">
            Mileage Overview
        </h2>

        <p class="mt-2 text-sm text-gray-400">
            Your running activity from Monday to Sunday.
        </p>
    </div>


    {{-- Weekly Stats --}}
    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

        {{-- Weekly Distance --}}
        <div class="rounded-xl border border-gray-800 bg-[#111111] p-4">
            <p class="text-sm text-gray-400">
                Weekly Distance
            </p>

            <h3 class="mt-2 text-2xl font-bold text-lime-400">
                {{ number_format($weeklyDistance, 2) }} KM
            </h3>
        </div>

        {{-- Workout --}}
        <div class="rounded-xl border border-gray-800 bg-[#111111] p-4">
            <p class="text-sm text-gray-400">
                Total Workout
            </p>

            <h3 class="mt-2 text-2xl font-bold text-white">
                {{ $weeklyTotal }}
            </h3>
        </div>

        {{-- Completed --}}
        <div class="rounded-xl border border-gray-800 bg-[#111111] p-4">
            <p class="text-sm text-gray-400">
                Completed
            </p>

            <h3 class="mt-2 text-2xl font-bold text-green-400">
                {{ $weeklyCompleted }} / {{ $weeklyTotal }}
            </h3>
        </div>

        {{-- Completion Rate --}}
        <div class="rounded-xl border border-gray-800 bg-[#111111] p-4">
            <p class="text-sm text-gray-400">
                Completion Rate
            </p>

            <h3 class="mt-2 text-2xl font-bold text-white">
                {{ $weeklyTotal > 0 ? round(($weeklyCompleted / $weeklyTotal) * 100) : 0 }}%
            </h3>

            <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-800">
                <div class="h-full rounded-full bg-lime-400"
                     style="width: {{ $weeklyTotal > 0 ? ($weeklyCompleted / $weeklyTotal) * 100 : 0 }}%">
                </div>
            </div>
        </div>

    </div>


    {{-- Weekly Mileage Chart --}}
    <div class="rounded-xl border border-gray-800 bg-[#111111] p-5">

        <div class="mb-6 flex items-center justify-between">
            <h3 class="font-semibold text-white">
                Daily Mileage
            </h3>

            <span class="text-xs text-gray-500">
                KM / Day
            </span>
        </div>


        {{-- Chart --}}
        <div class="grid grid-cols-7 items-end gap-2 sm:gap-4"
             style="height: 220px;">

            @foreach($weeklyMileage as $mileage)

                <div class="flex h-full flex-col items-center justify-end">

                    {{-- Distance --}}
                    <span class="mb-2 text-[10px] text-gray-400 sm:text-xs">
                        {{ number_format($mileage['distance'], 1) }}
                    </span>

                    {{-- Bar --}}
                    <div class="flex w-full items-end justify-center"
                         style="height: 160px;">

                        <div class="w-full max-w-[42px] rounded-t-lg bg-lime-400 transition-all duration-300 hover:bg-lime-300"
                             style="height: {{ $mileage['distance'] > 0 ? max(($mileage['distance'] / max(collect($weeklyMileage)->max('distance'), 1)) * 100, 8) : 3 }}%;">
                        </div>

                    </div>

                    {{-- Day --}}
                    <span class="mt-3 text-xs font-medium text-gray-400">
                        {{ $mileage['label'] }}
                    </span>

                    {{-- Date --}}
                    <span class="mt-1 text-[10px] text-gray-600">
                        {{ $mileage['date'] }}
                    </span>

                </div>

            @endforeach

        </div>

    </div>

</div>

{{-- RUNNING CALENDAR --}}
<div class="mb-8 overflow-hidden rounded-2xl border border-gray-800 bg-[#1c1c1c]">

    {{-- Calendar Header --}}
    <div class="flex flex-col gap-4 border-b border-gray-800 p-6 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <p class="text-sm font-medium uppercase tracking-widest text-lime-400">
                Training Calendar
            </p>

            <h2 class="mt-1 text-2xl font-bold text-white">
                {{ $selectedMonth->format('F Y') }}
            </h2>
        </div>

        {{-- Month Navigation --}}
        <div class="flex items-center gap-2">

            <a href="{{ route('schedules.index', ['month' => $previousMonth]) }}"
               class="rounded-lg border border-gray-700 px-4 py-2 text-gray-300 transition hover:border-lime-400 hover:text-lime-400">
                &larr; Previous
            </a>

            <a href="{{ route('schedules.index', ['month' => now()->format('Y-m')]) }}"
               class="rounded-lg border border-gray-700 px-4 py-2 text-sm text-gray-300 transition hover:bg-gray-800">
                Today
            </a>

            <a href="{{ route('schedules.index', ['month' => $nextMonth]) }}"
               class="rounded-lg border border-gray-700 px-4 py-2 text-gray-300 transition hover:border-lime-400 hover:text-lime-400">
                Next &rarr;
            </a>

        </div>

    </div>


    {{-- Calendar --}}
    <div class="p-4 sm:p-6">

        {{-- Day Names --}}
        <div class="mb-2 grid grid-cols-7 gap-2">

            @foreach(['MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN'] as $day)

                <div class="py-3 text-center text-xs font-semibold tracking-wider text-gray-500">
                    {{ $day }}
                </div>

            @endforeach

        </div>


        {{-- Calendar Dates --}}
        <div class="grid grid-cols-7 gap-2">

            @foreach($calendarDays as $calendarDay)

                <div class="min-h-[100px] rounded-xl border p-2 transition sm:min-h-[140px]

                    {{ $calendarDay['is_current_month']
                        ? 'border-gray-800 bg-[#111111]'
                        : 'border-gray-900 bg-[#171717] opacity-40' }}

                    {{ $calendarDay['is_today']
                        ? 'border-2 border-lime-400'
                        : '' }}

                    ">

                    {{-- Date Number --}}
                    <div class="mb-2 flex justify-end">

                        <span class="flex h-7 w-7 items-center justify-center rounded-full text-sm font-medium

                            {{ $calendarDay['is_today']
                                ? 'bg-lime-400 text-black'
                                : 'text-gray-400' }}">

                            {{ $calendarDay['date']->day }}

                        </span>

                    </div>


                    {{-- Training Schedule --}}
                    @foreach($calendarDay['schedules'] as $schedule)

                        <div class="mb-1 rounded-md p-1.5

                            {{ $schedule->status == 'completed'
                                ? 'bg-green-500/10'
                                : 'bg-lime-400/10' }}">

                            <p class="truncate text-[10px] font-bold sm:text-xs

                                {{ $schedule->status == 'completed'
                                    ? 'text-green-400'
                                    : 'text-lime-400' }}">

                                {{ $schedule->training_type }}

                            </p>

                            @if($schedule->target_distance)
                                <p class="mt-1 text-[10px] text-gray-400">
                                    {{ number_format((float) $schedule->target_distance, 1) }} km
                                </p>
                            @endif

                        </div>

                    @endforeach

                </div>

            @endforeach

        </div>


        {{-- Calendar Legend --}}
        <div class="mt-6 flex flex-wrap items-center gap-5 border-t border-gray-800 pt-5">

            <div class="flex items-center gap-2">
                <span class="h-3 w-3 rounded-full bg-lime-400"></span>
                <span class="text-xs text-gray-400">Planned</span>
            </div>

            <div class="flex items-center gap-2">
                <span class="h-3 w-3 rounded-full bg-green-400"></span>
                <span class="text-xs text-gray-400">Completed</span>
            </div>

            <div class="flex items-center gap-2">
                <span class="h-3 w-3 rounded-full border-2 border-lime-400"></span>
                <span class="text-xs text-gray-400">Today</span>
            </div>

        </div>

    </div>

</div>


            {{-- SCHEDULE TABLE --}}
            <div class="overflow-hidden rounded-2xl border border-gray-800 bg-[#1c1c1c]">

                <div class="border-b border-gray-800 px-6 py-5">
                    <h2 class="text-lg font-semibold text-white">
                        Your Training Plan
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Manage and track your planned running activities.
                    </p>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-[#252525] text-xs uppercase tracking-wider text-gray-400">
                            <tr>
                                <th class="px-6 py-4">Date</th>
                                <th class="px-6 py-4">Training</th>
                                <th class="px-6 py-4">Distance</th>
                                <th class="px-6 py-4">Duration</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-800">

                            @forelse($schedules as $schedule)

                                <tr class="transition hover:bg-[#252525]">

                                    {{-- Date --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-300">
                                        {{ $schedule->training_date->format('d M Y') }}
                                    </td>

                                    {{-- Training Type --}}
                                    <td class="px-6 py-4">
                                        <span class="font-medium text-white">
                                            {{ $schedule->training_type }}
                                        </span>
                                    </td>

                                    {{-- Distance --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-300">
                                        @if($schedule->target_distance)
                                            {{ number_format((float) $schedule->target_distance, 2) }} KM
                                        @else
                                            -
                                        @endif
                                    </td>

                                    {{-- Duration --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-300">
                                        @if($schedule->target_duration)
                                            {{ $schedule->target_duration }} min
                                        @else
                                            -
                                        @endif
                                    </td>

                                    {{-- Status --}}
                                    <td class="whitespace-nowrap px-6 py-4">

                                        @if($schedule->status == 'completed')

                                            <span class="rounded-full bg-green-500/10 px-3 py-1 text-xs font-medium text-green-400">
                                                Completed
                                            </span>

                                        @else

                                            <span class="rounded-full bg-lime-400/10 px-3 py-1 text-xs font-medium text-lime-400">
                                                Planned
                                            </span>

                                        @endif

                                    </td>

                                    {{-- Action --}}
                                    <td class="whitespace-nowrap px-6 py-4">

                                         {{-- Edit --}}
                                        <a href="{{ route('schedules.edit', $schedule->id) }}"
                                             class="inline-flex items-center px-3 py-2 bg-blue-500/10 text-blue-400 hover:bg-blue-500/20 rounded-lg text-sm font-medium transition">
                                             Edit
                                         </a>

                                            {{-- Complete Button --}}
                                            @if($schedule->status != 'completed')

                                                <form action="{{ route('schedules.complete', $schedule) }}"
                                                      method="POST">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="rounded-lg bg-lime-400 px-3 py-2 text-xs font-semibold text-black transition hover:bg-lime-300">
                                                        Complete
                                                    </button>

                                                </form>

                                            @endif

                                            {{-- Delete Button --}}
                                            <form action="{{ route('schedules.destroy', $schedule) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this schedule?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="rounded-lg border border-red-500/30 px-3 py-2 text-xs font-medium text-red-400 transition hover:bg-red-500/10">
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                {{-- Empty State --}}
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">

                                        <div class="mx-auto max-w-md">

                                            <div class="mb-4 text-4xl">
                                                🏃
                                            </div>

                                            <h3 class="text-lg font-semibold text-white">
                                                No Running Schedule Yet
                                            </h3>

                                            <p class="mt-2 text-sm text-gray-400">
                                                Start planning your running journey
                                                by creating your first workout.
                                            </p>

                                            <a href="{{ route('schedules.create') }}"
                                               class="mt-5 inline-block rounded-xl bg-lime-400 px-5 py-3 font-semibold text-black transition hover:bg-lime-300">
                                                Create Your First Schedule
                                            </a>

                                        </div>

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
