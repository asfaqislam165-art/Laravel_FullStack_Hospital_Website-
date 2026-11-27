<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8 sm:py-12 bg-gradient-to-br from-teal-50 via-white to-blue-50">
        <div class="w-full max-w-md">
            <!-- Top Logo / Title -->
            <header class="mb-6 text-center">
                <a href="/" class="text-2xl sm:text-3xl font-extrabold text-teal-700 tracking-wide inline-block hover:opacity-90 transition">
                    MediCare <span class="text-gray-800">Clinic</span>
                </a>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    Create an account to book appointments & access care
                </p>
            </header>

            <!-- Card Form Container -->
            <div class="w-full bg-white shadow-xl rounded-2xl border border-gray-100 p-6 sm:p-8">
                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Full Name -->
                    <div>
                        <label for="name" class="block font-medium text-sm text-gray-700 mb-1">Full Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="John Doe"
                            class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm px-4 py-2.5 transition">
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block font-medium text-sm text-gray-700 mb-1">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="john@example.com"
                            class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm px-4 py-2.5 transition">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block font-medium text-sm text-gray-700 mb-1">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••"
                            class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm px-4 py-2.5 transition">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block font-medium text-sm text-gray-700 mb-1">Confirm Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••"
                            class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm px-4 py-2.5 transition">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <!-- Forgot Password Link (Added here) -->
                    @if (Route::has('password.request'))
                        <div class="flex justify-end">
                            <a href="{{ route('password.request') }}" class="text-xs sm:text-sm text-teal-600 hover:text-teal-800 font-medium hover:underline transition">
                                Forgot password?
                            </a>
                        </div>
                    @endif

                    <!-- Submit Button -->
                    <div class="pt-1">
                        <button type="submit" 
                            class="w-full bg-teal-600 hover:bg-teal-700 active:bg-teal-800 text-white font-semibold py-3 px-4 rounded-xl shadow-md transition-colors duration-150 text-sm sm:text-base">
                            Create Account
                        </button>
                    </div>

                    <!-- Login Link -->
                    <div class="text-center pt-4 border-t border-gray-100 text-xs sm:text-sm text-gray-600">
                        Already have an account? 
                        <a href="{{ route('login') }}" class="text-teal-600 font-semibold hover:underline">Log in here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>