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

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased bg-slate-950">
    <div class="relative min-h-screen flex items-center justify-center px-6 py-12 overflow-hidden">
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute -top-20 left-1/4 w-80 h-80 rounded-full blur-3xl bg-blue-500/20"></div>
            <div class="absolute top-1/3 right-1/4 w-72 h-72 rounded-full blur-3xl bg-purple-500/20"></div>
            <div class="absolute -bottom-20 left-1/2 w-96 h-96 rounded-full blur-3xl bg-pink-500/20"></div>
        </div>

        <div class="relative z-10 w-full max-w-md">
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <x-application-logo class="w-10 h-10 fill-current text-blue-400" />
                    <span
                        class="text-xl font-black bg-clip-text text-transparent bg-gradient-to-r from-blue-400 via-purple-400 to-pink-400">
                        {{ config('app.name', 'Portfolio') }}
                    </span>
                </a>
            </div>

            <div
                class="w-full rounded-2xl border border-white/10 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md shadow-2xl shadow-blue-900/20 px-6 sm:px-8 py-8">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>

</html>
