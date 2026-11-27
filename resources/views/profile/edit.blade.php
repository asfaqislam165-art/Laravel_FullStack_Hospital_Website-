<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100 leading-tight flex items-center gap-2">
                <!-- User Profile Icon -->
                <svg class="w-7 h-7 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                {{ __('Account Settings & Profile') }}
            </h2>
            <span class="text-sm text-gray-500 dark:text-gray-400 hidden sm:inline">Manage your account details and security</span>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Section 1: Profile Information -->
            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700 transition hover:shadow-2xl">
                <div class="p-6 sm:p-8 border-b border-gray-100 dark:border-gray-700 bg-gradient-to-r from-gray-50/50 to-transparent dark:from-gray-700/20">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
                        Profile Information
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Update your account's profile information and email address.</p>
                </div>
                <div class="p-6 sm:p-8 max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Section 2: Update Password -->
            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700 transition hover:shadow-2xl">
                <div class="p-6 sm:p-8 border-b border-gray-100 dark:border-gray-700 bg-gradient-to-r from-gray-50/50 to-transparent dark:from-gray-700/20">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        Update Password
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Ensure your account is using a long, random password to stay secure.</p>
                </div>
                <div class="p-6 sm:p-8 max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Section 3: Delete Account -->
            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-red-100 dark:border-red-900/30 transition hover:shadow-2xl">
                <div class="p-6 sm:p-8 border-b border-red-100 dark:border-red-900/30 bg-red-50/30 dark:bg-red-950/10">
                    <h3 class="text-lg font-bold text-red-600 dark:text-red-400 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-red-600"></span>
                        Delete Account
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Permanently delete your account and all of its associated resources.</p>
                </div>
                <div class="p-6 sm:p-8 max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>