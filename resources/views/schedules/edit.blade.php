<x-app-layout>
    <div class="min-h-screen bg-[#111111] py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="mb-8">
                <a href="{{ route('schedules.index') }}"
                   class="text-sm text-gray-400 hover:text-lime-400 transition">
                    ← Back to Running Schedule
                </a>

                <h1 class="text-3xl font-bold text-white mt-4">
                    Edit Training Schedule
                </h1>

                <p class="text-gray-400 mt-2">
                    Update your running training plan.
                </p>
            </div>

            <!-- Form Card -->
            <div class="bg-[#1C1C1C] border border-gray-800 rounded-2xl p-6 sm:p-8">

                <form action="{{ route('schedules.update', $schedule->id) }}"
                      method="POST"
                      class="space-y-6">

                    @csrf
                    @method('PUT')

                    <!-- Training Date -->
                    <div>
                        <label for="training_date"
                               class="block text-sm font-medium text-gray-300 mb-2">
                            Training Date
                        </label>

                        <input type="date"
                               id="training_date"
                               name="training_date"
                               value="{{ old('training_date', $schedule->training_date->format('Y-m-d')) }}"
                               class="w-full rounded-lg bg-[#111111] border border-gray-700 text-white focus:border-lime-400 focus:ring-lime-400">

                        @error('training_date')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Training Type -->
                    <div>
                        <label for="training_type"
                               class="block text-sm font-medium text-gray-300 mb-2">
                            Training Type
                        </label>

                        <select id="training_type"
                                name="training_type"
                                class="w-full rounded-lg bg-[#111111] border border-gray-700 text-white focus:border-lime-400 focus:ring-lime-400">

                            @foreach(['Easy Run', 'Long Run', 'Tempo Run', 'Interval Training', 'Recovery Run', 'Race'] as $type)
                                <option value="{{ $type }}"
                                    {{ old('training_type', $schedule->training_type) == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>

                        @error('training_type')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Target Distance -->
                    <div>
                        <label for="target_distance"
                               class="block text-sm font-medium text-gray-300 mb-2">
                            Target Distance (KM)
                        </label>

                        <input type="number"
                               id="target_distance"
                               name="target_distance"
                               step="0.01"
                               min="0"
                               value="{{ old('target_distance', $schedule->target_distance) }}"
                               placeholder="Example: 10"
                               class="w-full rounded-lg bg-[#111111] border border-gray-700 text-white focus:border-lime-400 focus:ring-lime-400">

                        @error('target_distance')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Target Duration -->
                    <div>
                        <label for="target_duration"
                               class="block text-sm font-medium text-gray-300 mb-2">
                            Target Duration (Minutes)
                        </label>

                        <input type="number"
                               id="target_duration"
                               name="target_duration"
                               min="0"
                               value="{{ old('target_duration', $schedule->target_duration) }}"
                               placeholder="Example: 60"
                               class="w-full rounded-lg bg-[#111111] border border-gray-700 text-white focus:border-lime-400 focus:ring-lime-400">

                        @error('target_duration')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description"
                               class="block text-sm font-medium text-gray-300 mb-2">
                            Training Notes
                        </label>

                        <textarea id="description"
                                  name="description"
                                  rows="4"
                                  placeholder="Add your training notes..."
                                  class="w-full rounded-lg bg-[#111111] border border-gray-700 text-white focus:border-lime-400 focus:ring-lime-400">{{ old('description', $schedule->description) }}</textarea>

                        @error('description')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3 pt-4">

                        <button type="submit"
                                class="flex-1 bg-lime-400 hover:bg-lime-300 text-black font-bold py-3 px-6 rounded-lg transition">
                            Update Schedule
                        </button>

                        <a href="{{ route('schedules.index') }}"
                           class="flex-1 text-center bg-[#2A2A2A] hover:bg-[#333333] text-gray-300 font-semibold py-3 px-6 rounded-lg transition">
                            Cancel
                        </a>

                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
