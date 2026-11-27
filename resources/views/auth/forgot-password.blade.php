<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8 sm:py-12 bg-gradient-to-br from-teal-50 via-white to-blue-50">
        <div class="w-full max-w-md">
            <!-- Top Logo / Title -->
            <header class="mb-6 text-center">
                <a href="/" class="text-2xl sm:text-3xl font-extrabold text-teal-700 tracking-wide inline-block hover:opacity-90 transition">
                    MediCare <span class="text-gray-800">Clinic</span>
                </a>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    Reset your account password
                </p>
            </header>

            <!-- Card Form Container -->
            <div class="w-full bg-white shadow-xl rounded-2xl border border-gray-100 p-6 sm:p-8">
                <div class="mb-5 text-xs sm:text-sm text-gray-600 leading-relaxed bg-teal-50/60 p-3.5 rounded-xl border border-teal-100">
                    {{ __('Forgot your password? No problem. Enter your registered email address below and we will send a password reset link directly to your Gmail.') }}
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block font-medium text-sm text-gray-700 mb-1">Registered Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="john@gmail.com"
                            class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm px-4 py-2.5 transition">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit" 
                            class="w-full bg-teal-600 hover:bg-teal-700 active:bg-teal-800 text-white font-semibold py-3 px-4 rounded-xl shadow-md transition-colors duration-150 text-sm sm:text-base">
                            {{ __('Send Password Reset Link') }}
                        </button>
                    </div>

                    <!-- Back to Login -->
                    <div class="text-center pt-4 border-t border-gray-100 text-xs sm:text-sm text-gray-600">
                        Remembered your password? 
                        <a href="{{ route('login') }}" class="text-teal-600 font-semibold hover:underline">Back to Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>