
<x-app-layout>

    <div class="min-h-screen bg-[#0B0D0C] py-8 sm:py-10 px-4 text-white">

        <div class="max-w-4xl mx-auto">

            {{-- HEADER --}}
            <div class="mb-7">

                <div class="flex items-center gap-2 mb-3">
                    <span class="w-2 h-2 rounded-full bg-lime-400"></span>

                    <span class="text-lime-400 text-xs font-bold
                                 uppercase tracking-[0.2em]">
                        Run Tracking
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold text-white">
                    Edit Your Run
                </h1>

                <p class="text-gray-400 mt-2 text-sm sm:text-base">
                    Perbarui data latihan lari kamu.
                </p>

            </div>

            {{-- FORM CARD --}}
            <div class="bg-[#171A18] border border-[#292E29]
                        rounded-2xl shadow-xl overflow-hidden">

                {{-- CARD HEADER --}}
                <div class="px-6 sm:px-8 py-6 border-b border-[#292E29]">

                    <h2 class="text-lg font-semibold text-white">
                        Update Running Activity
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Edit informasi dan hasil latihanmu.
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

                    <form action="{{ route('trainings.update', $training->id) }}"
                          method="POST"
                          class="runlog-form">

                        @csrf
                        @method('PUT')

                        {{-- ================================= --}}
                        {{-- RUN INFORMATION --}}
                        {{-- ================================= --}}

                        <div class="mb-8">

                            <div class="mb-5">

                                <h3 class="text-sm font-bold text-lime-400
                                           uppercase tracking-wider">
                                    Run Information
                                </h3>

                                <p class="text-xs text-gray-500 mt-1">
                                    Informasi dasar latihan kamu.
                                </p>

                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                {{-- TRAINING DATE --}}
                                <div>

                                    <label for="training_date"
                                           class="block text-sm font-medium
                                                  text-gray-300 mb-2">
                                        Training Date
                                    </label>

                                    <input
                                        type="date"
                                        id="training_date"
                                        name="training_date"
                                        value="{{ old('training_date', $training->training_date) }}"
                                        required
                                        class="w-full px-4 py-3">

                                </div>

                                {{-- TRAINING TYPE --}}
                                <div>

                                    <label for="training_type"
                                           class="block text-sm font-medium
                                                  text-gray-300 mb-2">
                                        Training Type
                                    </label>

                                    <select
                                        id="training_type"
                                        name="training_type"
                                        required
                                        class="w-full px-4 py-3">

                                        @foreach(['Easy Run', 'Long Run', 'Tempo Run', 'Interval', 'Recovery Run', 'Race'] as $type)

                                            <option value="{{ $type }}"
                                                {{ old('training_type', $training->training_type) == $type ? 'selected' : '' }}>
                                                {{ $type }}
                                            </option>

                                        @endforeach

                                    </select>

                                </div>

                            </div>

                        </div>

                        {{-- ================================= --}}
                        {{-- RUN METRICS --}}
                        {{-- ================================= --}}

                        <div class="mb-8">

                            <div class="mb-5">

                                <h3 class="text-sm font-bold text-lime-400
                                           uppercase tracking-wider">
                                    Run Metrics
                                </h3>

                                <p class="text-xs text-gray-500 mt-1">
                                    Catat hasil dan performa latihan.
                                </p>

                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                                {{-- DISTANCE --}}
                                <div>

                                    <label for="distance"
                                           class="block text-sm font-medium
                                                  text-gray-300 mb-2">
                                        Distance (KM)
                                    </label>

                                    <input
                                        type="number"
                                        id="distance"
                                        name="distance"
                                        step="0.01"
                                        min="0.01"
                                        value="{{ old('distance', $training->distance) }}"
                                        placeholder="Contoh: 5.00"
                                        required
                                        class="w-full px-4 py-3">

                                </div>

                                {{-- DURATION --}}
                                <div>

                                    <label for="duration"
                                           class="block text-sm font-medium
                                                  text-gray-300 mb-2">
                                        Duration (Minutes)
                                    </label>

                                    <input
                                        type="number"
                                        id="duration"
                                        name="duration"
                                        min="1"
                                        value="{{ old('duration', $training->duration) }}"
                                        placeholder="Contoh: 30"
                                        required
                                        class="w-full px-4 py-3">

                                </div>

                                {{-- PACE --}}
                                <div>

                                    <label for="pace"
                                           class="block text-sm font-medium
                                                  text-gray-300 mb-2">
                                        Pace (Seconds/KM)
                                    </label>

                                    <input
                                        type="number"
                                        id="pace"
                                        name="pace"
                                        min="1"
                                        value="{{ old('pace', $training->pace) }}"
                                        placeholder="Contoh: 360"
                                        class="w-full px-4 py-3">

                                    <p class="text-xs text-gray-500 mt-2">
                                        Contoh pace 6:00/km = 360 detik.
                                    </p>

                                </div>

                                {{-- STEPS --}}
                                <div>

                                    <label for="steps"
                                           class="block text-sm font-medium
                                                  text-gray-300 mb-2">
                                        Steps
                                    </label>

                                    <input
                                        type="number"
                                        id="steps"
                                        name="steps"
                                        min="0"
                                        value="{{ old('steps', $training->steps) }}"
                                        placeholder="Contoh: 6500"
                                        class="w-full px-4 py-3">

                                </div>

                                {{-- CALORIES --}}
                                <div>

                                    <label for="calories"
                                           class="block text-sm font-medium
                                                  text-gray-300 mb-2">
                                        Calories (Kcal)
                                    </label>

                                    <input
                                        type="number"
                                        id="calories"
                                        name="calories"
                                        min="0"
                                        value="{{ old('calories', $training->calories) }}"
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

                                <h3 class="text-sm font-bold text-lime-400
                                           uppercase tracking-wider">
                                    Notes
                                </h3>

                                <p class="text-xs text-gray-500 mt-1">
                                    Tambahkan catatan mengenai latihanmu.
                                </p>

                            </div>

                            <textarea
                                id="notes"
                                name="notes"
                                rows="4"
                                placeholder="Bagaimana latihanmu hari ini?"
                                class="w-full px-4 py-3 resize-y">{{ old('notes', $training->notes) }}</textarea>

                        </div>

                        {{-- ================================= --}}
                        {{-- BUTTONS --}}
                        {{-- ================================= --}}

                        <div class="flex flex-col-reverse sm:flex-row gap-3
                                    border-t border-[#292E29] pt-6">

                            {{-- CANCEL --}}
                            <a href="{{ route('trainings.index') }}"
                               class="inline-flex justify-center items-center
                                      px-6 py-3 rounded-xl
                                      bg-[#252925] border border-[#343A34]
                                      hover:bg-[#303630]
                                      text-gray-300 font-semibold
                                      transition duration-200">

                                Cancel

                            </a>

                            {{-- UPDATE --}}
                            <button
                                type="submit"
                                class="inline-flex flex-1 justify-center
                                       items-center gap-2
                                       bg-lime-400 hover:bg-lime-300
                                       text-black font-bold
                                       px-6 py-3 rounded-xl
                                       transition duration-200">

                                Update Training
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
