
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Add New Run
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#0B0D0C] py-8 sm:py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-[#171A18] border border-[#292E29]
                        rounded-2xl shadow-xl overflow-hidden">

                {{-- HEADER --}}
                <div class="px-6 sm:px-8 py-7 border-b border-[#292E29]">

                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-2 h-2 rounded-full bg-lime-400"></span>
                        <span class="text-lime-400 text-xs font-bold tracking-[0.2em] uppercase">
                            Run Tracking
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-bold text-white">
                        Record Your Run
                    </h1>

                    <p class="text-gray-400 mt-2 text-sm">
                        Masukkan detail latihan lari yang telah kamu lakukan.
                    </p>

                </div>

                {{-- FORM BODY --}}
                <div class="p-6 sm:p-8">

                    {{-- VALIDATION ERRORS --}}
                    @if ($errors->any())
                        <div class="mb-6 bg-red-500/10 border border-red-500/20
                                    text-red-400 p-4 rounded-xl">

                            <strong>Terjadi kesalahan:</strong>

                            <ul class="list-disc ml-5 mt-2 text-sm space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>

                        </div>
                    @endif

                    <form action="{{ route('trainings.store') }}"
                          method="POST"
                          class="runlog-form">

                        @csrf

                        {{-- ================================= --}}
                        {{-- RUN INFORMATION --}}
                        {{-- ================================= --}}

                        <div class="mb-8">

                            <div class="mb-5">
                                <h2 class="text-sm font-bold text-lime-400 uppercase tracking-wider">
                                    Run Information
                                </h2>

                                <p class="text-xs text-gray-500 mt-1">
                                    Informasi dasar latihan kamu.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                {{-- TRAINING DATE --}}
                                <div>

                                    <label for="training_date"
                                           class="block text-sm font-medium text-gray-300 mb-2">
                                        Training Date
                                    </label>

                                    <input
                                        type="date"
                                        id="training_date"
                                        name="training_date"
                                        value="{{ old('training_date', date('Y-m-d')) }}"
                                        required
                                        class="w-full px-4 py-3">

                                </div>

                                {{-- TRAINING TYPE --}}
                                <div>

                                    <label for="training_type"
                                           class="block text-sm font-medium text-gray-300 mb-2">
                                        Training Type
                                    </label>

                                    <select
                                        id="training_type"
                                        name="training_type"
                                        required
                                        class="w-full px-4 py-3">

                                        <option value="">
                                            -- Pilih jenis latihan --
                                        </option>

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

                                        <option value="Interval"
                                            {{ old('training_type') == 'Interval' ? 'selected' : '' }}>
                                            Interval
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

                                </div>

                            </div>

                        </div>

                        {{-- ================================= --}}
                        {{-- RUN METRICS --}}
                        {{-- ================================= --}}

                        <div class="mb-8">

                            <div class="mb-5">
                                <h2 class="text-sm font-bold text-lime-400 uppercase tracking-wider">
                                    Run Metrics
                                </h2>

                                <p class="text-xs text-gray-500 mt-1">
                                    Catat hasil dan performa latihan.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                                {{-- DISTANCE --}}
                                <div>

                                    <label for="distance"
                                           class="block text-sm font-medium text-gray-300 mb-2">
                                        Distance (KM)
                                    </label>

                                    <input
                                        type="number"
                                        id="distance"
                                        name="distance"
                                        value="{{ old('distance') }}"
                                        step="0.01"
                                        min="0.01"
                                        placeholder="Contoh: 5.00"
                                        required
                                        class="w-full px-4 py-3">

                                </div>

                                {{-- DURATION --}}
                                <div>

                                    <label for="duration"
                                           class="block text-sm font-medium text-gray-300 mb-2">
                                        Duration (Minutes)
                                    </label>

                                    <input
                                        type="number"
                                        id="duration"
                                        name="duration"
                                        value="{{ old('duration') }}"
                                        min="1"
                                        placeholder="Contoh: 30"
                                        required
                                        class="w-full px-4 py-3">

                                </div>

                                {{-- STEPS --}}
                                <div>

                                    <label for="steps"
                                           class="block text-sm font-medium text-gray-300 mb-2">
                                        Steps
                                    </label>

                                    <input
                                        type="number"
                                        id="steps"
                                        name="steps"
                                        value="{{ old('steps') }}"
                                        min="0"
                                        placeholder="Contoh: 6500"
                                        class="w-full px-4 py-3">

                                </div>

                                {{-- CALORIES --}}
                                <div>

                                    <label for="calories"
                                           class="block text-sm font-medium text-gray-300 mb-2">
                                        Calories (Kcal)
                                    </label>

                                    <input
                                        type="number"
                                        id="calories"
                                        name="calories"
                                        value="{{ old('calories') }}"
                                        min="0"
                                        placeholder="Contoh: 350"
                                        class="w-full px-4 py-3">

                                </div>

                            </div>

                        </div>

                        {{-- ================================= --}}
                        {{-- NOTES --}}
                        {{-- ================================= --}}

                        <div class="mb-8">

                            <div class="mb-5">
                                <h2 class="text-sm font-bold text-lime-400 uppercase tracking-wider">
                                    Notes
                                </h2>

                                <p class="text-xs text-gray-500 mt-1">
                                    Tambahkan catatan mengenai latihanmu.
                                </p>
                            </div>

                            <textarea
                                id="notes"
                                name="notes"
                                rows="4"
                                placeholder="Bagaimana latihanmu hari ini? Contoh: Cuaca bagus, pace stabil, merasa nyaman selama berlari."
                                class="w-full px-4 py-3 resize-y">{{ old('notes') }}</textarea>

                        </div>

                        {{-- ================================= --}}
                        {{-- BUTTONS --}}
                        {{-- ================================= --}}

                        <div class="flex flex-col-reverse sm:flex-row gap-3
                                    border-t border-[#292E29] pt-6">

                            <a href="{{ route('trainings.index') }}"
                               class="inline-flex justify-center items-center
                                      px-6 py-3 rounded-xl
                                      bg-[#252925] border border-[#343A34]
                                      hover:bg-[#303630]
                                      text-gray-300 font-semibold
                                      transition duration-200">

                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="inline-flex flex-1 justify-center items-center gap-2
                                       bg-lime-400 hover:bg-lime-300
                                       text-black font-bold
                                       px-6 py-3 rounded-xl
                                       transition duration-200">

                                Save Training
                                <span>→</span>

                            </button>

                        </div>

                    </form>

                </div>

            </div>

            {{-- FOOTER --}}
            <div class="text-center mt-6">
                <p class="text-xs text-gray-600">
                    RUNLOG — Run. Track. Improve.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
