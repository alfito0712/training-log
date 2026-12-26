<section class="space-y-6">

    {{-- DELETE ACCOUNT DESCRIPTION --}}
    <header>
        <h2 class="text-lg font-semibold text-red-400">
            {{ __('Delete Account') }}
        </h2>

        <p class="mt-2 text-sm leading-relaxed text-gray-400">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    {{-- DELETE BUTTON --}}
    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="rounded-xl border border-red-500/30 bg-red-500/10 px-5 py-3 text-sm font-semibold text-red-400 transition hover:border-red-500 hover:bg-red-500 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-[#1B201C]"
    >
        {{ __('Delete Account') }}
    </button>

    {{-- CONFIRMATION MODAL --}}
    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>

        <form method="post" action="{{ route('profile.destroy') }}" class="space-y-6 p-6 sm:p-8">
            @csrf
            @method('delete')

            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-500/10 text-red-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M3 6h18M8 6V4h8v2m-9 2l1 12h8l1-12M10 11v4m4-4v4"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-white">
                        {{ __('Delete Your Account?') }}
                    </h2>
                    <p class="text-xs text-red-400">
                        This action cannot be undone.
                    </p>
                </div>
            </div>

            <p class="text-sm leading-relaxed text-gray-400">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            {{-- PASSWORD --}}
            <div>
                <label for="password" class="text-sm font-medium text-gray-300">
                    {{ __('Enter Your Password') }}
                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    placeholder="{{ __('Password') }}"
                    class="mt-2 block w-full rounded-xl border border-[#343D35] bg-[#111111] px-4 py-3 text-sm text-white placeholder-gray-500 focus:border-red-400 focus:ring-1 focus:ring-red-400"
                >

                <x-input-error
                    :messages="$errors->userDeletion->get('password')"
                    class="mt-2"
                />
            </div>

            {{-- ACTION BUTTONS --}}
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="rounded-xl border border-[#343D35] px-5 py-3 text-sm font-semibold text-gray-300 transition hover:bg-[#2C332D]"
                >
                    {{ __('Cancel') }}
                </button>

                <button
                    type="submit"
                    class="rounded-xl bg-red-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-[#1B201C]"
                >
                    {{ __('Yes, Delete My Account') }}
                </button>

            </div>
        </form>

    </x-modal>
</section>
