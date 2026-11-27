<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900" x-data="{ open: false }">
            
            <!-- Navigation Menu -->
            <nav class="bg-white dark:bg-gray-800 shadow-sm sticky top-0 z-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex">
                            <!-- Logo -->
                            <div class="shrink-0 flex items-center">
                                <a href="{{ Auth::check() && Auth::user()->usertype == 'admin' ? route('admin.dashboard') : route('home') }}" class="font-bold text-lg text-teal-600 dark:text-teal-400 flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-md bg-teal-600 text-white flex items-center justify-center text-sm">
                                        <i class="fa-solid fa-hospital"></i>
                                    </span>
                                    {{ Auth::check() && Auth::user()->usertype == 'admin' ? 'Admin Panel' : config('app.name', 'Laravel') }}
                                </a>
                            </div>

                            <!-- Navigation Links -->
                            <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                                @if(Auth::check() && Auth::user()->usertype == 'admin')
                                    <!-- Admin Navigation Links -->
                                    <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                                        {{ __('Dashboard') }}
                                    </x-nav-link>
                                    <x-nav-link :href="route('admin.doctors.index')" :active="request()->routeIs('admin.doctors*')">
                                        {{ __('Doctors') }}
                                    </x-nav-link>
                                    <x-nav-link :href="route('admin.facilities.index')" :active="request()->routeIs('admin.facilities*')">
                                        {{ __('Facilities') }}
                                    </x-nav-link>
                                    <x-nav-link :href="route('admin.appointments.index')" :active="request()->routeIs('admin.appointments*')">
                                        {{ __('Appointments') }}
                                    </x-nav-link>
                                    <!-- Added Admin Reviews Link Here -->
                                    <x-nav-link :href="route('admin.reviews.index')" :active="request()->routeIs('admin.reviews*')">
                                        {{ __('Reviews') }}
                                    </x-nav-link>
                                @else
                                    <!-- Public / User Navigation Links -->
                                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                                        {{ __('Home') }}
                                    </x-nav-link>
                                    <x-nav-link :href="route('doctors')" :active="request()->routeIs('doctors')">
                                        {{ __('Doctors') }}
                                    </x-nav-link>
                                    <x-nav-link :href="route('facilities')" :active="request()->routeIs('facilities')">
                                        {{ __('Facilities') }}
                                    </x-nav-link>
                                    <x-nav-link :href="route('services')" :active="request()->routeIs('services')">
                                        {{ __('Services') }}
                                    </x-nav-link>
                                    <x-nav-link :href="route('appointment')" :active="request()->routeIs('appointment')">
                                        {{ __('Book Appointment') }}
                                    </x-nav-link>
                                    <x-nav-link :href="route('reviews')" :active="request()->routeIs('reviews')">
                                        {{ __('Reviews') }}
                                    </x-nav-link>
                                    <x-nav-link :href="route('about')" :active="request()->routeIs('about')">
                                        {{ __('About Us') }}
                                    </x-nav-link>
                                    <x-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                                        {{ __('Contact') }}
                                    </x-nav-link>
                                @endif
                            </div>
                        </div>

                        <!-- Settings Dropdown -->
                        <div class="hidden sm:flex sm:items-center sm:ml-6">
                            @auth
                                <div class="relative" x-data="{ dropdown: false }">
                                    <button @click="dropdown = !dropdown" class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition">
                                        <div>{{ Auth::user()->name }}</div>
                                        <div class="ml-1">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </button>

                                    <div x-show="dropdown" @click.outside="dropdown = false" class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-700 rounded-md shadow-lg py-1 border border-gray-200 dark:border-gray-600 z-50">
                                        @if(Auth::user()->usertype !== 'admin')
                                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">My Appointments</a>
                                        @endif
                                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">Profile</a>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">
                                                {{ __('Log Out') }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <div class="space-x-4">
                                    <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-600 dark:text-gray-300 hover:text-gray-900">Log in</a>
                                    <a href="{{ route('register') }}" class="text-sm font-semibold text-white bg-teal-600 px-4 py-2 rounded-md hover:bg-teal-700">Register</a>
                                </div>
                            @endauth
                        </div>

                        <!-- Hamburger Button (Mobile) -->
                        <div class="-mr-2 flex items-center sm:hidden">
                            <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none transition">
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Responsive Navigation Menu (Mobile) -->
                <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white dark:bg-gray-800">
                    <div class="pt-2 pb-3 space-y-1">
                        @if(Auth::check() && Auth::user()->usertype == 'admin')
                            <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                                {{ __('Dashboard') }}
                            </x-responsive-nav-link>
                            <x-responsive-nav-link :href="route('admin.doctors.index')" :active="request()->routeIs('admin.doctors*')">
                                {{ __('Doctors') }}
                            </x-responsive-nav-link>
                            <x-responsive-nav-link :href="route('admin.facilities.index')" :active="request()->routeIs('admin.facilities*')">
                                {{ __('Facilities') }}
                            </x-responsive-nav-link>
                            <x-responsive-nav-link :href="route('admin.appointments.index')" :active="request()->routeIs('admin.appointments*')">
                                {{ __('Appointments') }}
                            </x-responsive-nav-link>
                            <!-- Added Mobile Admin Reviews Link -->
                            <x-responsive-nav-link :href="route('admin.reviews.index')" :active="request()->routeIs('admin.reviews*')">
                                {{ __('Reviews') }}
                            </x-responsive-nav-link>
                        @else
                            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                                {{ __('Home') }}
                            </x-responsive-nav-link>
                            <x-responsive-nav-link :href="route('doctors')" :active="request()->routeIs('doctors')">
                                {{ __('Doctors') }}
                            </x-responsive-nav-link>
                            <x-responsive-nav-link :href="route('facilities')" :active="request()->routeIs('facilities')">
                                {{ __('Facilities') }}
                            </x-responsive-nav-link>
                            <x-responsive-nav-link :href="route('services')" :active="request()->routeIs('services')">
                                {{ __('Services') }}
                            </x-responsive-nav-link>
                            <x-responsive-nav-link :href="route('appointment')" :active="request()->routeIs('appointment')">
                                {{ __('Book Appointment') }}
                            </x-responsive-nav-link>
                            <x-responsive-nav-link :href="route('reviews')" :active="request()->routeIs('reviews')">
                                {{ __('Reviews') }}
                            </x-responsive-nav-link>
                            <x-responsive-nav-link :href="route('about')" :active="request()->routeIs('about')">
                                {{ __('About Us') }}
                            </x-responsive-nav-link>
                            <x-responsive-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                                {{ __('Contact') }}
                            </x-responsive-nav-link>
                        @endif
                    </div>

                    <!-- Responsive Settings Options -->
                    @auth
                        <div class="pt-4 pb-1 border-t border-gray-100 dark:border-gray-700">
                            <div class="px-4">
                                <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                            </div>

                            <div class="mt-3 space-y-1">
                                @if(Auth::user()->usertype !== 'admin')
                                    <x-responsive-nav-link :href="route('dashboard')">
                                        {{ __('My Appointments') }}
                                    </x-responsive-nav-link>
                                @endif
                                <x-responsive-nav-link :href="route('profile.edit')">
                                    {{ __('Profile') }}
                                </x-responsive-nav-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-responsive-nav-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                        {{ __('Log Out') }}
                                    </x-responsive-nav-link>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="pt-4 pb-4 border-t border-gray-100 dark:border-gray-700 px-4 space-y-2">
                            <a href="{{ route('login') }}" class="block text-center w-full py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-gray-100 dark:bg-gray-700 rounded-md">Log in</a>
                            <a href="{{ route('register') }}" class="block text-center w-full py-2 text-sm font-semibold text-white bg-teal-600 rounded-md">Register</a>
                        </div>
                    @endauth
                </div>
            </nav>

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>