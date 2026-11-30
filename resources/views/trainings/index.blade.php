
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Training History
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#0B0D0C] py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- PAGE HEADER --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 mb-8">

                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-2 h-2 rounded-full bg-lime-400"></span>
                        <span class="text-lime-400 text-sm font-medium tracking-wider uppercase">
                            Run Tracking
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">
                        My Running History
                    </h1>

                    <p class="text-gray-400 mt-2">
                        Catat dan pantau perkembangan latihan lari kamu.
                    </p>
                </div>

                {{-- ADD NEW RUN --}}
                <a href="{{ route('trainings.create') }}"
                   class="inline-flex items-center justify-center gap-2
                          bg-lime-400 hover:bg-lime-300
                          text-black font-semibold
                          px-5 py-3 rounded-xl
                          transition duration-200
                          shadow-lg shadow-lime-400/10">

                    <span class="text-lg">+</span>
                    Add New Run
                </a>

            </div>

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl
                            bg-lime-400/10 border border-lime-400/20
                            text-lime-400 flex items-center gap-3">

                    <span class="text-lg">✓</span>

                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- TRAINING TABLE CARD --}}
            <div class="bg-[#171A18] border border-[#292E29]
                        rounded-2xl overflow-hidden
                        shadow-xl shadow-black/20">

                {{-- TABLE HEADER --}}
                <div class="px-6 py-5 border-b border-[#292E29]
                            flex flex-col sm:flex-row
                            sm:items-center sm:justify-between gap-3">

                    <div>
                        <h2 class="text-lg font-semibold text-white">
                            Training Records
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Catatan latihan terakhir kamu
                        </p>
                    </div>

                    <div class="px-3 py-1.5 rounded-lg
                                bg-[#222622] border border-[#303630]">

                        <span class="text-lime-400 font-semibold">
                            {{ $trainings->count() }}
                        </span>

                        <span class="text-gray-400 text-sm ml-1">
                            Records
                        </span>
                    </div>

                </div>

                @if($trainings->count() > 0)

                    {{-- RESPONSIVE TABLE --}}
                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-[#292E29]">

                            {{-- TABLE HEAD --}}
                            <thead class="bg-[#1D211D]">

                                <tr>
                                    <th class="px-6 py-4 text-left
                                               text-xs font-semibold text-gray-400
                                               uppercase tracking-wider whitespace-nowrap">
                                        Date
                                    </th>

                                    <th class="px-6 py-4 text-left
                                               text-xs font-semibold text-gray-400
                                               uppercase tracking-wider whitespace-nowrap">
                                        Type
                                    </th>

                                    <th class="px-6 py-4 text-left
                                               text-xs font-semibold text-gray-400
                                               uppercase tracking-wider whitespace-nowrap">
                                        Distance
                                    </th>

                                    <th class="px-6 py-4 text-left
                                               text-xs font-semibold text-gray-400
                                               uppercase tracking-wider whitespace-nowrap">
                                        Duration
                                    </th>

                                    <th class="px-6 py-4 text-left
                                               text-xs font-semibold text-gray-400
                                               uppercase tracking-wider whitespace-nowrap">
                                        Pace
                                    </th>

                                    <th class="px-6 py-4 text-left
                                               text-xs font-semibold text-gray-400
                                               uppercase tracking-wider whitespace-nowrap">
                                        Steps
                                    </th>

                                    <th class="px-6 py-4 text-left
                                               text-xs font-semibold text-gray-400
                                               uppercase tracking-wider whitespace-nowrap">
                                        Action
                                    </th>
                                </tr>

                            </thead>

                            {{-- TABLE BODY --}}
                            <tbody class="divide-y divide-[#292E29]">

                                @foreach($trainings as $training)

                                    <tr class="hover:bg-[#202420] transition duration-200">

                                        {{-- DATE --}}
                                        <td class="px-6 py-5 whitespace-nowrap">

                                            <span class="text-gray-300 font-medium">
                                                {{ $training->training_date->format('d M Y') }}
                                            </span>

                                        </td>

                                        {{-- TYPE --}}
                                        <td class="px-6 py-5 whitespace-nowrap">

                                            <span class="inline-flex items-center
                                                         px-3 py-1 rounded-full
                                                         bg-lime-400/10
                                                         border border-lime-400/10
                                                         text-lime-400
                                                         text-xs font-semibold">

                                                {{ $training->training_type }}

                                            </span>

                                        </td>

                                        {{-- DISTANCE --}}
                                        <td class="px-6 py-5 whitespace-nowrap">

                                            <span class="text-white font-bold">
                                                {{ number_format($training->distance, 2) }}
                                            </span>

                                            <span class="text-gray-500 text-sm">
                                                km
                                            </span>

                                        </td>

                                        {{-- DURATION --}}
                                        <td class="px-6 py-5 whitespace-nowrap">

                                            <span class="text-gray-300">
                                                {{ $training->duration }}
                                            </span>

                                            <span class="text-gray-500 text-sm">
                                                min
                                            </span>

                                        </td>

                                        {{-- PACE --}}
                                        <td class="px-6 py-5 whitespace-nowrap">

                                            @php
                                                $pace = (int) $training->pace;
                                                $minutes = floor($pace / 60);
                                                $seconds = $pace % 60;
                                            @endphp

                                            <span class="text-lime-400 font-medium">
                                                {{ $minutes }}:{{ sprintf('%02d', $seconds) }}
                                            </span>

                                            <span class="text-gray-500 text-sm">
                                                /km
                                            </span>

                                        </td>

                                        {{-- STEPS --}}
                                        <td class="px-6 py-5 whitespace-nowrap">

                                            <span class="text-gray-300">
                                                {{ number_format($training->steps ?? 0) }}
                                            </span>

                                            <span class="text-gray-500 text-xs">
                                                steps
                                            </span>

                                        </td>

                                        {{-- ACTION --}}
                                        <td class="px-6 py-5 whitespace-nowrap">

                                            <div class="flex items-center gap-2">

                                                {{-- DETAIL --}}
                                                <a href="{{ route('trainings.show', $training) }}"
                                                   class="px-3 py-1.5 rounded-lg
                                                          text-xs font-semibold
                                                          bg-[#252A25]
                                                          text-lime-400
                                                          hover:bg-lime-400
                                                          hover:text-black
                                                          transition duration-200">

                                                    Detail
                                                </a>

                                                {{-- EDIT --}}
                                                <a href="{{ route('trainings.edit', $training) }}"
                                                   class="px-3 py-1.5 rounded-lg
                                                          text-xs font-semibold
                                                          bg-[#252A35]
                                                          text-blue-400
                                                          hover:bg-blue-500
                                                          hover:text-white
                                                          transition duration-200">

                                                    Edit
                                                </a>

                                                {{-- DELETE --}}
                                                <form action="{{ route('trainings.destroy', $training) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus latihan ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="px-3 py-1.5 rounded-lg
                                                                   text-xs font-semibold
                                                                   bg-[#2A2020]
                                                                   text-red-400
                                                                   hover:bg-red-500
                                                                   hover:text-white
                                                                   transition duration-200">

                                                        Delete
                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    {{-- EMPTY STATE --}}
                    <div class="text-center py-20 px-6">

                        <div class="w-20 h-20 mx-auto mb-5
                                    rounded-2xl bg-[#222622]
                                    border border-[#303630]
                                    flex items-center justify-center">

                            <span class="text-4xl">🏃</span>

                        </div>

                        <h3 class="text-xl font-bold text-white">
                            Belum ada latihan
                        </h3>

                        <p class="text-gray-400 mt-2 max-w-md mx-auto">
                            Mulai catat latihan lari pertamamu hari ini
                            dan bangun konsistensi bersama RUNLOG.
                        </p>

                        <a href="{{ route('trainings.create') }}"
                           class="inline-flex items-center gap-2 mt-6
                                  bg-lime-400 hover:bg-lime-300
                                  text-black font-semibold
                                  px-5 py-3 rounded-xl
                                  transition duration-200">

                            + Tambahkan Latihan

                        </a>

                    </div>

                @endif

            </div>

            {{-- FOOTER --}}
            <div class="flex flex-col sm:flex-row sm:justify-between
                        gap-2 mt-5 px-1">

                <p class="text-xs text-gray-600">
                    RUNLOG — Run. Track. Improve.
                </p>

                <p class="text-xs text-gray-600">
                    Keep moving. Keep improving.
                </p>

            </div>

        </div>
    </div>
</x-app-layout>
