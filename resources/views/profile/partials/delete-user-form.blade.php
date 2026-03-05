<section class="space-y-6">
    <header class="mb-6">
        <h2 class="text-2xl font-bold text-red-700 dark:text-red-400">{{ __('Delete Account') }}</h2>
        <p class="mt-2 text-sm text-red-600 dark:text-red-400">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <button type="button" onclick="document.getElementById('confirm-user-deletion').style.display='flex'"
        class="inline-flex items-center rounded-lg bg-red-600 px-6 py-3 font-semibold text-white shadow-lg shadow-red-500/30 transition-all hover:bg-red-700 duration-300">
        {{ __('Delete Account') }}
    </button>

    <!-- Modal -->
    <div id="confirm-user-deletion" style="display: none;"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div
            class="w-full max-w-md rounded-xl border border-red-200 bg-white p-8 shadow-lg dark:border-red-900/30 dark:bg-gray-800">
            <h2 class="text-2xl font-bold text-red-700 dark:text-red-400">
                {{ __('Are you sure you want to delete your account?') }}</h2>

            <p class="mt-4 text-sm text-gray-600 dark:text-gray-400">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            <form method="post" action="{{ route('profile.destroy') }}" class="mt-6 space-y-4">
                @csrf
                @method('delete')

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                    <input id="password" name="password" type="password" placeholder="Enter your password"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-base text-gray-900 placeholder-gray-400 transition-colors focus:border-red-500 focus:ring-2 focus:ring-red-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                        required>
                    @error('password', 'userDeletion')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button"
                        onclick="document.getElementById('confirm-user-deletion').style.display='none'"
                        class="flex-1 rounded-lg border border-gray-300 px-4 py-3 font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit"
                        class="flex-1 rounded-lg bg-red-600 px-4 py-3 font-medium text-white transition-all hover:bg-red-700">
                        {{ __('Delete Account') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
