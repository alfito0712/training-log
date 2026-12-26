<section>
    <header>
        <h2 class="text-lg font-semibold text-white">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-400">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="text-sm font-medium text-gray-300">
                {{ __('Name') }}
            </label>

            <input id="name" name="name" type="text"
                class="mt-2 block w-full rounded-xl border border-[#343D35] bg-[#111111] px-4 py-3 text-sm text-white placeholder-gray-500 focus:border-lime-400 focus:ring-1 focus:ring-lime-400"
                value="{{ old('name', $user->name) }}"
                required autofocus autocomplete="name">

            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="text-sm font-medium text-gray-300">
                {{ __('Email') }}
            </label>

            <input id="email" name="email" type="email"
                class="mt-2 block w-full rounded-xl border border-[#343D35] bg-[#111111] px-4 py-3 text-sm text-white placeholder-gray-500 focus:border-lime-400 focus:ring-1 focus:ring-lime-400"
                value="{{ old('email', $user->email) }}"
                required autocomplete="username">

            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 rounded-xl border border-yellow-500/20 bg-yellow-500/5 p-4">
                    <p class="text-sm text-yellow-400">
                        {{ __('Your email address is unverified.') }}
                    </p>

                    <button form="send-verification"
                        class="mt-2 text-sm text-lime-400 underline hover:text-lime-300">
                        {{ __('Click here to re-send the verification email.') }}
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm text-green-400">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <button type="submit"
                class="rounded-xl bg-lime-400 px-6 py-3 text-sm font-bold text-[#111111] transition hover:bg-lime-300 focus:outline-none focus:ring-2 focus:ring-lime-400 focus:ring-offset-2 focus:ring-offset-[#1B201C]">
                {{ __('Save Changes') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2000)"
                   class="text-sm text-lime-400">
                    <span class="mr-1">✓</span>{{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>
</section>
