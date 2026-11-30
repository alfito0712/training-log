
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-lime-400">
            Add Running Schedule
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#111111] py-10">
        <div class="mx-auto max-w-3xl px-6">

            <div class="mb-8">
                <h1 class="text-3xl font-bold text-white">
                    Plan Your Next Run
                </h1>

                <p class="mt-2 text-gray-400">
                    Create a new running training schedule.
                </p>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-[#1c1c1c] p-8">

                <form action="{{ route('trainings.store') }}"
                method="POST"
                class="runlog-form">

                    @csrf

                    {{-- Training Date --}}
                    <div>
                        <label for="training_date"
                               class="mb-2 block text-sm font-medium text-gray-300">
                            Training Date
                        </label>

                        <input type="date"
                               id="training_date"
                               name="training_date"
                               value="{{ old('training_date') }}"
                               required
                               class="w-full rounded-lg border border-gray-700 bg-[#111111] px-4 py-3 text-white focus:border-lime-400 focus:ring-lime-400">

                        @error('training_date')
                            <p class="mt-2 text-sm text-red-400">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Training Type --}}
                    <div>
                        <label for="training_type"
                               class="mb-2 block text-sm font-medium text-gray-300">
                            Training Type
                        </label>

                        <select id="training_type"
                                name="training_type"
                                required
                                class="w-full rounded-lg border border-gray-700 bg-[#111111] px-4 py-3 text-white focus:border-lime-400 focus:ring-lime-400">

                            <option value="">Select Training Type</option>

                            <option value="Easy Run"
                                {{ old('training_type') == 'Easy Run' ? 'selected' : '' }}>
                                Easy Run
                            </option>

                            <option value="Long Run"
                                {{ old('training_type') == 'Long Run' ? 'selected' : '' }}>
                                Long Run
                            </option>

                            <option value="Tempo Run"
                                {{ old('training_type') == 'Tempo Run' ? 'selected' : '' }}>
                                Tempo Run
                            </option>

                            <option value="Interval Training"
                                {{ old('training_type') == 'Interval Training' ? 'selected' : '' }}>
                                Interval Training
                            </option>

                            <option value="Recovery Run"
                                {{ old('training_type') == 'Recovery Run' ? 'selected' : '' }}>
                                Recovery Run
                            </option>

                            <option value="Race"
                                {{ old('training_type') == 'Race' ? 'selected' : '' }}>
                                Race
                            </option>
                        </select>

                        @error('training_type')
                            <p class="mt-2 text-sm text-red-400">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Target Distance --}}
                    <div>
                        <label for="target_distance"
                               class="mb-2 block text-sm font-medium text-gray-300">
                            Target Distance (KM)
                        </label>

                        <input type="number"
                               id="target_distance"
                               name="target_distance"
                               value="{{ old('target_distance') }}"
                               step="0.01"
                               min="0"
                               placeholder="Example: 10"
                               class="w-full rounded-lg border border-gray-700 bg-[#111111] px-4 py-3 text-white placeholder-gray-600 focus:border-lime-400 focus:ring-lime-400">

                        @error('target_distance')
                            <p class="mt-2 text-sm text-red-400">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Target Duration --}}
                    <div>
                        <label for="target_duration"
                               class="mb-2 block text-sm font-medium text-gray-300">
                            Target Duration (Minutes)
                        </label>

                        <input type="number"
                               id="target_duration"
                               name="target_duration"
                               value="{{ old('target_duration') }}"
                               min="0"
                               placeholder="Example: 60"
                               class="w-full rounded-lg border border-gray-700 bg-[#111111] px-4 py-3 text-white placeholder-gray-600 focus:border-lime-400 focus:ring-lime-400">

                        @error('target_duration')
                            <p class="mt-2 text-sm text-red-400">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label for="description"
                               class="mb-2 block text-sm font-medium text-gray-300">
                            Description
                        </label>

                        <textarea id="description"
                                  name="description"
                                  rows="4"
                                  placeholder="Write your training plan or notes..."
                                  class="w-full rounded-lg border border-gray-700 bg-[#111111] px-4 py-3 text-white placeholder-gray-600 focus:border-lime-400 focus:ring-lime-400">{{ old('description') }}</textarea>

                        @error('description')
                            <p class="mt-2 text-sm text-red-400">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Buttons --}}
                    <div class="flex flex-col gap-3 pt-4 sm:flex-row">

                        <button type="submit"
                                class="flex-1 rounded-lg bg-lime-400 px-6 py-3 font-bold text-black transition hover:bg-lime-300">
                            Save Schedule
                        </button>

                        <a href="{{ route('schedules.index') }}"
                           class="flex-1 rounded-lg border border-gray-700 px-6 py-3 text-center font-medium text-gray-300 transition hover:bg-gray-800">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
