<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-lime-400">
                Account Settings
            </p>
            <h2 class="mt-1 text-2xl font-bold text-white">
                Profile Settings
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Manage your personal information and account security.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#111111] py-10">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- PROFILE INFORMATION --}}
            <div class="rounded-2xl border border-[#2C332D] bg-[#1B201C] p-6 shadow-lg sm:p-8">
                <div class="mb-6 flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-lime-400/10 text-lime-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-white">Personal Information</h3>
                        <p class="text-xs text-gray-500">Your account details</p>
                    </div>
                </div>

                @include('profile.partials.update-profile-information-form')
            </div>

            {{-- UPDATE PASSWORD --}}
            <div class="rounded-2xl border border-[#2C332D] bg-[#1B201C] p-6 shadow-lg sm:p-8">
                <div class="mb-6 flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-lime-400/10 text-lime-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M16 11V7a4 4 0 00-8 0v4m-2 0h12a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6a2 2 0 012-2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-white">Account Security</h3>
                        <p class="text-xs text-gray-500">Manage your password</p>
                    </div>
                </div>

                @include('profile.partials.update-password-form')
            </div>

            {{-- DELETE ACCOUNT --}}
            <div class="rounded-2xl border border-red-900/40 bg-[#1B201C] p-6 shadow-lg sm:p-8">
                <div class="mb-6 flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-500/10 text-red-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M3 6h18M8 6V4h8v2m-9 0l1 14h8l1-14M10 11v5m4-5v5"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-white">Danger Zone</h3>
                        <p class="text-xs text-gray-500">Permanently delete your account</p>
                    </div>
                </div>

                @include('profile.partials.delete-user-form')
            </div>

            {{-- FOOTER --}}
            <div class="flex flex-col justify-between gap-3 border-t border-[#2C332D] pt-6 sm:flex-row sm:items-center">
                <p class="text-xs tracking-wide text-gray-600">
                    RUN<span class="text-lime-400">LOG</span> · Running Performance Analytics
                </p>

                <a href="{{ route('dashboard') }}"
                   class="text-sm text-gray-400 transition hover:text-lime-400">
                    ← Back to Dashboard
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
