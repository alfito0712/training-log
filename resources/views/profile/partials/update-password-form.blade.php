<section>
    <header>
        <h2 class="text-lg font-semibold text-white">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-gray-400">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        {{-- CURRENT PASSWORD --}}
        <div>
            <label for="update_password_current_password"
                   class="text-sm font-medium text-gray-300">
                {{ __('Current Password') }}
            </label>

            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                class="mt-2 block w-full rounded-xl border border-[#343D35] bg-[#111111] px-4 py-3 text-sm text-white placeholder-gray-500 focus:border-lime-400 focus:ring-1 focus:ring-lime-400"
            >

            <x-input-error
                :messages="$errors->updatePassword->get('current_password')"
                class="mt-2"
            />
        </div>

        {{-- NEW PASSWORD --}}
        <div>
            <label for="update_password_password"
                   class="text-sm font-medium text-gray-300">
                {{ __('New Password') }}
            </label>

            <input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="new-password"
                class="mt-2 block w-full rounded-xl border border-[#343D35] bg-[#111111] px-4 py-3 text-sm text-white placeholder-gray-500 focus:border-lime-400 focus:ring-1 focus:ring-lime-400"
            >

            <x-input-error
                :messages="$errors->updatePassword->get('password')"
                class="mt-2"
            />
        </div>

        {{-- CONFIRM PASSWORD --}}
        <div>
            <label for="update_password_password_confirmation"
                   class="text-sm font-medium text-gray-300">
                {{ __('Confirm Password') }}
            </label>

            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="mt-2 block w-full rounded-xl border border-[#343D35] bg-[#111111] px-4 py-3 text-sm text-white placeholder-gray-500 focus:border-lime-400 focus:ring-1 focus:ring-lime-400"
            >

            <x-input-error
                :messages="$errors->updatePassword->get('password_confirmation')"
                class="mt-2"
            />
        </div>

        {{-- SAVE BUTTON --}}
        <div class="flex flex-wrap items-center gap-4">
            <button type="submit"
                class="rounded-xl bg-lime-400 px-6 py-3 text-sm font-bold text-[#111111] transition hover:bg-lime-300 focus:outline-none focus:ring-2 focus:ring-lime-400 focus:ring-offset-2 focus:ring-offset-[#1B201C]">
                {{ __('Update Password') }}
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-lime-400"
                >
                    ✓ {{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>
</section>
