<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8 sm:py-12 bg-gradient-to-br from-teal-50 via-white to-blue-50">
        <div class="w-full max-w-md">
            <!-- Top Logo / Title -->
            <header class="mb-6 text-center">
                <a href="/" class="text-2xl sm:text-3xl font-extrabold text-teal-700 tracking-wide inline-block hover:opacity-90 transition">
                    MediCare <span class="text-gray-800">Clinic</span>
                </a>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    Sign in to manage your appointments & health profile
                </p>
            </header>

            <!-- Card Form Container -->
            <div class="w-full bg-white shadow-xl rounded-2xl border border-gray-100 p-6 sm:p-8">
                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block font-medium text-sm text-gray-700 mb-1">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="john@example.com"
                            class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm px-4 py-2.5 transition">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block font-medium text-sm text-gray-700 mb-1">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••"
                            class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm px-4 py-2.5 transition">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between text-xs sm:text-sm">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500 w-4 h-4">
                            <span class="ms-2 text-gray-600">Remember me</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-teal-600 hover:text-teal-800 font-medium hover:underline transition" href="{{ route('password.request') }}">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit" 
                            class="w-full bg-teal-600 hover:bg-teal-700 active:bg-teal-800 text-white font-semibold py-3 px-4 rounded-xl shadow-md transition-colors duration-150 text-sm sm:text-base">
                            Log In
                        </button>
                    </div>

                    <!-- Register Link -->
                    <div class="text-center pt-4 border-t border-gray-100 text-xs sm:text-sm text-gray-600">
                        Don't have an account? 
                        <a href="{{ route('register') }}" class="text-teal-600 font-semibold hover:underline">Register now</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>