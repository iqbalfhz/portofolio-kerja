<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-3xl font-black text-gray-900 dark:text-white">Welcome Back</h1>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Sign in to manage your portfolio and content.</p>
    </div>

    <x-auth-session-status class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700"
        :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email Address')" class="text-gray-700 dark:text-gray-300" />
            <x-text-input id="email"
                class="mt-2 block w-full px-5 py-4 text-base rounded-xl border-gray-300 dark:border-slate-700 dark:bg-slate-900/70 dark:text-gray-100 focus:border-blue-500 focus:ring-blue-500"
                type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" class="text-gray-700 dark:text-gray-300" />
            <x-text-input id="password"
                class="mt-2 block w-full px-5 py-4 text-base rounded-xl border-gray-300 dark:border-slate-700 dark:bg-slate-900/70 dark:text-gray-100 focus:border-blue-500 focus:ring-blue-500"
                type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-4">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                <input id="remember_me" type="checkbox" name="remember"
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <span>{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-blue-600 hover:text-blue-500 dark:text-blue-400 dark:hover:text-blue-300"
                    href="{{ route('password.request') }}">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <button type="submit"
            class="w-full inline-flex justify-center items-center rounded-xl px-5 py-3 font-semibold text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 shadow-lg shadow-blue-500/30 transition-all duration-300">
            {{ __('Log in') }}
        </button>
    </form>
</x-guest-layout>
