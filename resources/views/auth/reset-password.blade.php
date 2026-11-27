<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8 sm:py-12 bg-gradient-to-br from-teal-50 via-white to-blue-50">
        <div class="w-full max-w-md">
            <!-- Top Logo / Title -->
            <header class="mb-6 text-center">
                <a href="/" class="text-2xl sm:text-3xl font-extrabold text-teal-700 tracking-wide inline-block hover:opacity-90 transition">
                    MediCare <span class="text-gray-800">Clinic</span>
                </a>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    Create a strong new password for your account
                </p>
            </header>

            <!-- Card Form Container -->
            <div class="w-full bg-white shadow-xl rounded-2xl border border-gray-100 p-6 sm:p-8">
                <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                    @csrf

                    <!-- Password Reset Token -->
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block font-medium text-sm text-gray-700 mb-1">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                            class="w-full border-gray-300 bg-gray-50 rounded-xl shadow-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm px-4 py-2.5 transition">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- New Password -->
                    <div>
                        <label for="password" class="block font-medium text-sm text-gray-700 mb-1">New Password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••"
                            class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm px-4 py-2.5 transition">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block font-medium text-sm text-gray-700 mb-1">Confirm New Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••"
                            class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm px-4 py-2.5 transition">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" 
                            class="w-full bg-teal-600 hover:bg-teal-700 active:bg-teal-800 text-white font-semibold py-3 px-4 rounded-xl shadow-md transition-colors duration-150 text-sm sm:text-base">
                            {{ __('Reset Password') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>