
<x-app-layout>

    <div class="min-h-screen bg-[#111111] py-10 text-white">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-widest text-lime-400">
                        RUNLOG · Strength Training
                    </p>

                    <h1 class="mt-2 text-3xl font-bold">
                        Weight Training
                    </h1>

                    <p class="mt-2 text-gray-400">
                        Track your strength workouts and exercise progress.
                    </p>
                </div>

                <a href="{{ route('weight-trainings.create') }}"
                   class="inline-flex items-center justify-center rounded-xl bg-lime-400 px-5 py-3 font-semibold text-black transition hover:bg-lime-300">
                    + Add Weight Training
                </a>
            </div>

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="rounded-xl border border-lime-400/30 bg-lime-400/10 p-4 text-lime-400">
                    {{ session('success') }}
                </div>
            @endif

            {{-- TRAINING LIST --}}
            <div class="rounded-2xl border border-[#2C332D] bg-[#1B201C] p-6">

                <div class="mb-6">
                    <h2 class="text-xl font-bold">Training History</h2>
                    <p class="mt-1 text-sm text-gray-400">
                        Your recorded weight training sessions.
                    </p>
                </div>

                @forelse ($weightTrainings as $training)

                    @php
                        $totalSets = $training->exercises->sum('sets');

                        $totalVolume = $training->exercises->sum(function ($exercise) {
                            return $exercise->sets * $exercise->reps * $exercise->weight_kg;
                        });
                    @endphp

                    <div class="mb-4 rounded-xl border border-[#2C332D] bg-[#111111] p-5 last:mb-0">

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                            <div>
                                <p class="text-sm text-lime-400">
                                    {{ $training->training_date->format('d M Y') }}
                                </p>

                                <h3 class="mt-1 text-lg font-bold">
                                    {{ $training->session_name }}
                                </h3>

                                <p class="mt-2 text-sm text-gray-400">
                                    {{ $training->exercises->count() }} Exercises
                                    · {{ $totalSets }} Sets
                                    @if ($training->duration)
                                        · {{ $training->duration }} Minutes
                                    @endif
                                </p>
                            </div>

                            <div class="flex flex-wrap gap-2">

                                <a href="{{ route('weight-trainings.show', $training) }}"
                                   class="rounded-lg border border-gray-600 px-4 py-2 text-sm text-gray-300 transition hover:bg-gray-800">
                                    Details
                                </a>

                                <a href="{{ route('weight-trainings.edit', $training) }}"
                                   class="rounded-lg border border-lime-400/40 px-4 py-2 text-sm text-lime-400 transition hover:bg-lime-400/10">
                                    Edit
                                </a>

                                <form action="{{ route('weight-trainings.destroy', $training) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this training session?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="rounded-lg border border-red-500/40 px-4 py-2 text-sm text-red-400 transition hover:bg-red-500/10">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">

                            <div class="rounded-lg bg-[#1B201C] p-4">
                                <p class="text-xs text-gray-400">Total Exercises</p>
                                <p class="mt-1 text-xl font-bold">
                                    {{ $training->exercises->count() }}
                                </p>
                            </div>

                            <div class="rounded-lg bg-[#1B201C] p-4">
                                <p class="text-xs text-gray-400">Training Volume</p>
                                <p class="mt-1 text-xl font-bold text-lime-400">
                                    {{ number_format($totalVolume, 1) }} kg
                                </p>
                            </div>

                        </div>

                    </div>

                @empty

                    <div class="py-16 text-center">

                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-lime-400/10 text-3xl">
                            🏋️
                        </div>

                        <h3 class="mt-5 text-lg font-bold">
                            No Weight Training Yet
                        </h3>

                        <p class="mt-2 text-sm text-gray-400">
                            Start recording your first strength training session.
                        </p>

                        <a href="{{ route('weight-trainings.create') }}"
                           class="mt-6 inline-flex rounded-xl bg-lime-400 px-5 py-3 font-semibold text-black transition hover:bg-lime-300">
                            Add Your First Training
                        </a>

                    </div>

                @endforelse

                {{-- PAGINATION --}}
                <div class="mt-6">
                    {{ $weightTrainings->links() }}
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="flex flex-col gap-3 border-t border-gray-800 pt-6 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-gray-500">
                    RUNLOG · Strength Training Analytics
                </p>

                <a href="{{ route('dashboard') }}"
                   class="text-sm text-lime-400 transition hover:text-lime-300">
                    ← Back to Dashboard
                </a>
            </div>

        </div>
    </div>

</x-app-layout>
