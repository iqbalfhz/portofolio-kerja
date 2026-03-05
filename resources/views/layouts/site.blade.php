<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'Portfolio') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .animate-gradient {
            animation: gradientShift 8s ease infinite;
            background-size: 200% 200%;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes glow {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
            }

            50% {
                box-shadow: 0 0 30px rgba(59, 130, 246, 0.6);
            }
        }

        .animate-glow {
            animation: glow 2s ease-in-out infinite;
        }
    </style>
</head>

<body class="bg-white dark:bg-slate-950 text-gray-900 dark:text-white antialiased overflow-x-hidden">
    <!-- Navigation Header -->
    <header
        class="sticky top-0 z-50 border-b border-gray-200/50 dark:border-slate-700/50 bg-white/80 dark:bg-slate-950/80 backdrop-blur-md">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 md:px-8">
            <!-- Logo -->
            <a href="{{ route('home') }}"
                class="group relative text-2xl font-black bg-clip-text text-transparent bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 dark:from-blue-400 dark:via-purple-400 dark:to-pink-400">
                Portfolio
                <span
                    class="absolute bottom-0 left-0 w-0 h-0.5 bg-gradient-to-r from-blue-600 to-purple-600 group-hover:w-full transition-all duration-300"></span>
            </a>

            <div class="flex items-center gap-8">
                <!-- Navigation Links -->
                <div class="hidden md:flex items-center gap-8 text-sm">
                    <a href="{{ route('home') }}"
                        class="group relative font-medium transition {{ request()->routeIs('home') ? 'text-blue-600 dark:text-blue-400' : 'text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400' }}">
                        Home
                        <span
                            class="absolute bottom-0 left-0 h-0.5 bg-blue-600 transition-all duration-300 {{ request()->routeIs('home') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                    </a>
                    <a href="{{ route('blog.index') }}"
                        class="group relative font-medium transition {{ request()->routeIs('blog.*') ? 'text-blue-600 dark:text-blue-400' : 'text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400' }}">
                        Blog
                        <span
                            class="absolute bottom-0 left-0 h-0.5 bg-blue-600 transition-all duration-300 {{ request()->routeIs('blog.*') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                    </a>
                    <a href="{{ route('projects') }}"
                        class="group relative font-medium transition {{ request()->routeIs('projects') ? 'text-blue-600 dark:text-blue-400' : 'text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400' }}">
                        Projects
                        <span
                            class="absolute bottom-0 left-0 h-0.5 bg-blue-600 transition-all duration-300 {{ request()->routeIs('projects') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                    </a>
                    <a href="{{ route('about') }}"
                        class="group relative font-medium transition {{ request()->routeIs('about') ? 'text-blue-600 dark:text-blue-400' : 'text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400' }}">
                        About
                        <span
                            class="absolute bottom-0 left-0 h-0.5 bg-blue-600 transition-all duration-300 {{ request()->routeIs('about') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                    </a>
                    <a href="{{ route('skills') }}"
                        class="group relative font-medium transition {{ request()->routeIs('skills') ? 'text-blue-600 dark:text-blue-400' : 'text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400' }}">
                        Skills
                        <span
                            class="absolute bottom-0 left-0 h-0.5 bg-blue-600 transition-all duration-300 {{ request()->routeIs('skills') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                    </a>
                    <a href="{{ route('contact') }}"
                        class="group relative font-medium transition {{ request()->routeIs('contact') ? 'text-blue-600 dark:text-blue-400' : 'text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400' }}">
                        Contact
                        <span
                            class="absolute bottom-0 left-0 h-0.5 bg-blue-600 transition-all duration-300 {{ request()->routeIs('contact') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                    </a>
                </div>

                <!-- Auth Buttons -->
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ auth()->user()->is_admin ? route('admin.analytics.index') : route('profile.edit') }}"
                            class="px-4 py-2 text-sm font-semibold rounded-lg text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:shadow-lg hover:shadow-blue-500/50 hover:scale-105 transition-all duration-300">
                            {{ auth()->user()->is_admin ? 'Admin Panel' : 'Profile' }}
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-4 py-2 text-sm font-semibold rounded-lg text-blue-600 dark:text-blue-400 hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 dark:hover:from-slate-800 dark:hover:to-slate-800 transition-all duration-300">
                            Login
                        </a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        @if (session('success'))
            <div
                class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 px-6 py-4 rounded-lg max-w-7xl mx-auto mt-6">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div
                class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 px-6 py-4 rounded-lg max-w-7xl mx-auto mt-6">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer
        class="border-t border-gray-200/50 dark:border-slate-700/50 bg-gradient-to-b from-white to-gray-50 dark:from-slate-950 dark:to-slate-900 py-16 px-6 md:px-8 mt-20">
        <div class="mx-auto max-w-7xl">
            <div class="grid md:grid-cols-4 gap-12 mb-12">
                <!-- About Column -->
                <div>
                    <h3
                        class="font-bold text-lg mb-2 bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-purple-600">
                        Portfolio
                    </h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                        Creative developer and designer building amazing digital experiences with modern technologies.
                    </p>
                </div>

                <!-- Navigation Column -->
                <div>
                    <h4 class="font-semibold mb-4 text-gray-900 dark:text-white">Navigation</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('home') }}"
                                class="text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition">Home</a>
                        </li>
                        <li><a href="{{ route('blog.index') }}"
                                class="text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition">Blog</a>
                        </li>
                        <li><a href="{{ route('about') }}"
                                class="text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition">About</a>
                        </li>
                        <li><a href="{{ route('contact') }}"
                                class="text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition">Contact</a>
                        </li>
                    </ul>
                </div>

                <!-- Resources Column -->
                <div>
                    <h4 class="font-semibold mb-4 text-gray-900 dark:text-white">Resources</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('blog.index') }}"
                                class="text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition">Articles</a>
                        </li>
                        <li><a href="{{ route('projects') }}"
                                class="text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition">Projects</a>
                        </li>
                        <li><a href="{{ route('skills') }}"
                                class="text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition">Skills</a>
                        </li>
                    </ul>
                </div>

                <!-- Social Column -->
                <div>
                    <h4 class="font-semibold mb-4 text-gray-900 dark:text-white">Connect</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="https://linkedin.com/in/yourprofile" target="_blank"
                                class="text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition">LinkedIn</a>
                        </li>
                        <li><a href="https://github.com/iqbalfhz" target="_blank"
                                class="text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition">GitHub</a>
                        </li>
                        <li><a href="https://twitter.com/yourhandle" target="_blank"
                                class="text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition">Twitter</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-gray-200/50 dark:border-slate-700/50 pt-8">
                <p class="text-gray-600 dark:text-gray-400 text-sm text-center">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Portfolio') }}. All rights reserved. ✨
                </p>
            </div>
        </div>
    </footer>
</body>

</html>
