<nav x-data="{ open: false }" class="bg-[#111111] border-b border-gray-800">

    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex">

                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-lime-400" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    <!-- Dashboard -->
                    <x-nav-link
                        :href="route('dashboard')"
                        :active="request()->routeIs('dashboard')"
                        class="text-gray-300 hover:text-lime-400"
                    >
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <!-- Running Schedule -->
                    <x-nav-link
                        :href="route('schedules.index')"
                        :active="request()->routeIs('schedules.*')"
                        class="text-gray-300 hover:text-lime-400"
                    >
                        Running Schedule
                    </x-nav-link>

                    <!-- Training History -->
                    <x-nav-link
                        :href="route('trainings.index')"
                        :active="request()->routeIs('trainings.*')"
                        class="text-gray-300 hover:text-lime-400"
                    >
                        Training History
                    </x-nav-link>

                    <!-- Weight Training -->
<x-nav-link
    :href="route('weight-trainings.index')"
    :active="request()->routeIs('weight-trainings.*')"
    class="text-gray-300 hover:text-lime-400"
>
    Weight Training
</x-nav-link>

                    <!-- Training Insight -->
                    <x-nav-link
                        :href="route('insights.index')"
                        :active="request()->routeIs('insights.*')"
                        class="text-gray-300 hover:text-lime-400"
                    >
                        Training Insight
                    </x-nav-link>

                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">

                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-gray-700 text-sm leading-4 font-medium rounded-md text-gray-200 bg-[#1c1c1c] hover:text-lime-400 hover:border-lime-400 focus:outline-none transition duration-150 ease-in-out">

                            <div>{{ Auth::user()?->name ?? 'Guest' }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>

                        </button>
                    </x-slot>

                    <x-slot name="content">

                        <!-- Profile -->
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                            >
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>

                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">

                <button
                    @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-300 hover:text-lime-400 hover:bg-gray-800 focus:outline-none transition duration-150 ease-in-out"
                >
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">

                        <path
                            :class="{'hidden': open, 'inline-flex': ! open}"
                            class="inline-flex"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />

                        <path
                            :class="{'hidden': ! open, 'inline-flex': open}"
                            class="hidden"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />

                    </svg>
                </button>

            </div>

        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#111111] border-t border-gray-800">

        <!-- Mobile Navigation Links -->
        <div class="pt-2 pb-3 space-y-1">

            <!-- Dashboard -->
            <x-responsive-nav-link
                :href="route('dashboard')"
                :active="request()->routeIs('dashboard')"
                class="text-gray-300 hover:text-lime-400"
            >
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <!-- Running Schedule -->
            <x-responsive-nav-link
                :href="route('schedules.index')"
                :active="request()->routeIs('schedules.*')"
                class="text-gray-300 hover:text-lime-400"
            >
                Running Schedule
            </x-responsive-nav-link>

            <!-- Training History -->
            <x-responsive-nav-link
                :href="route('trainings.index')"
                :active="request()->routeIs('trainings.*')"
                class="text-gray-300 hover:text-lime-400"
            >
                Training History
            </x-responsive-nav-link>

            <!-- Training Insight -->
            <x-responsive-nav-link
                :href="route('insights.index')"
                :active="request()->routeIs('insights.*')"
                class="text-gray-300 hover:text-lime-400"
            >
                Training Insight
            </x-responsive-nav-link>

           <!-- Weight Training -->
<x-responsive-nav-link
    :href="route('weight-trainings.index')"
    :active="request()->routeIs('weight-trainings.*')"
    class="text-gray-300 hover:text-lime-400"
>
    Weight Training
</x-responsive-nav-link>
        </div>


        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-800">

            <div class="px-4">

                <div class="font-medium text-base text-white">
                    {{ Auth::user()?->name ?? 'Guest' }}
                </div>

                <div class="font-medium text-sm text-gray-400">
                    {{ Auth::user()?->email ?? '' }}
                </div>

            </div>

            <div class="mt-3 space-y-1">

                <!-- Profile -->
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link
                        :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                    >
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>

            </div>
        </div>

    </div>

</nav>
