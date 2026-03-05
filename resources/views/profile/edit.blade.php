<x-app-layout>
    <div class="py-12 bg-gradient-to-br from-slate-50 to-slate-100 dark:from-gray-900 dark:to-gray-800 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">Account Settings</h1>
                <p class="text-gray-600 dark:text-gray-400">Manage your profile information, password, and account
                    security.</p>
            </div>

            <!-- Session Status -->
            @if (session('status') === 'profile-updated')
                <div
                    class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700 dark:border-green-900/30 dark:bg-green-900/20 dark:text-green-400">
                    {{ __('Profile updated successfully!') }}
                </div>
            @endif

            @if (session('status') === 'password-updated')
                <div
                    class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700 dark:border-green-900/30 dark:bg-green-900/20 dark:text-green-400">
                    {{ __('Password updated successfully!') }}
                </div>
            @endif

            <!-- Forms -->
            <div class="space-y-6">
                <!-- Update Profile -->
                <div
                    class="rounded-xl border border-gray-200 bg-white p-8 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <!-- Update Password -->
                <div
                    class="rounded-xl border border-gray-200 bg-white p-8 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    @include('profile.partials.update-password-form')
                </div>

                <!-- Delete Account -->
                <div
                    class="rounded-xl border border-red-200 bg-red-50 p-8 shadow-sm dark:border-red-900/30 dark:bg-red-900/10">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
