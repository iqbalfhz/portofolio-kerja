<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>

<body class="bg-slate-100 text-slate-900" x-data="{ sidebarOpen: true }">
    <div class="min-h-screen flex bg-gradient-to-br from-slate-100 to-slate-200/60">
        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'w-64' : 'w-20'"
            class="fixed left-0 top-0 h-screen border-r border-slate-200 bg-white/95 backdrop-blur-sm shadow-xl transition-all duration-300 z-50">

            <!-- Sidebar Header -->
            <div class="flex items-center justify-between border-b border-slate-200 px-4 py-6">
                <h1 :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0'"
                    class="text-lg font-black bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-purple-600 transition-all duration-300 overflow-hidden">
                    Admin
                </h1>
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg hover:bg-slate-100 transition-colors">
                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            :d="sidebarOpen ? 'M15 19l-7-7 7-7' : 'M9 5l7 7-7 7'" />
                    </svg>
                </button>
            </div>

            <!-- Sidebar Menu -->
            <nav class="flex-1 space-y-2 px-3 py-6">
                <!-- Analytics -->
                <a href="{{ route('admin.analytics.index') }}"
                    :class="'{{ request()->routeIs('admin.analytics.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }} flex items-center gap-3 px-3 py-3 rounded-lg transition-colors'"
                    title="Analytics">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0 hidden'"
                        class="transition-all duration-300 font-medium">Analytics</span>
                </a>

                <!-- Posts -->
                <a href="{{ route('admin.blog-posts.index') }}"
                    :class="'{{ request()->routeIs('admin.blog-posts.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }} flex items-center gap-3 px-3 py-3 rounded-lg transition-colors'"
                    title="Posts">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <span :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0 hidden'"
                        class="transition-all duration-300 font-medium">Posts</span>
                </a>

                <!-- Categories -->
                <a href="{{ route('admin.blog-categories.index') }}"
                    :class="'{{ request()->routeIs('admin.blog-categories.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }} flex items-center gap-3 px-3 py-3 rounded-lg transition-colors'"
                    title="Categories">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 21H3a1 1 0 01-1-1V7a1 1 0 011-1h4M11 21h8a1 1 0 001-1v-7a1 1 0 00-1-1h-8M11 13V5a1 1 0 011-1h8a1 1 0 011 1v8M3 5h4v8" />
                    </svg>
                    <span :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0 hidden'"
                        class="transition-all duration-300 font-medium">Categories</span>
                </a>

                <!-- Tags -->
                <a href="{{ route('admin.blog-tags.index') }}"
                    :class="'{{ request()->routeIs('admin.blog-tags.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }} flex items-center gap-3 px-3 py-3 rounded-lg transition-colors'"
                    title="Tags">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0 hidden'"
                        class="transition-all duration-300 font-medium">Tags</span>
                </a>

                <!-- Comments -->
                <a href="{{ route('admin.blog-comments.index') }}"
                    :class="'{{ request()->routeIs('admin.blog-comments.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }} flex items-center gap-3 px-3 py-3 rounded-lg transition-colors'"
                    title="Comments">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 8h10M7 12h4m1 8l-4-2H5a2 2 0 01-2-2V6a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 01-2 2h-2.172a2 2 0 00-1.414.586l-4.414 4.414z" />
                    </svg>
                    <span :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0 hidden'"
                        class="transition-all duration-300 font-medium">Comments</span>
                </a>
            </nav>

            <!-- Sidebar Footer -->
            <div class="border-t border-slate-200 space-y-2 px-3 py-6">
                <!-- View Blog -->
                <a href="{{ route('blog.index') }}"
                    :class="'text-slate-700 hover:bg-slate-100 flex items-center gap-3 px-3 py-3 rounded-lg transition-colors'"
                    title="View Blog" target="_blank">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0 hidden'"
                        class="transition-all duration-300 font-medium">View Blog</span>
                </a>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        :class="'w-full text-left text-red-600 hover:bg-red-50 flex items-center gap-3 px-3 py-3 rounded-lg transition-colors'"
                        title="Logout">
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0 hidden'"
                            class="transition-all duration-300 font-medium">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main :class="sidebarOpen ? 'ml-64' : 'ml-20'" class="flex-1 transition-all duration-300">
            <!-- Top Bar -->
            <header class="border-b border-slate-200/80 bg-white/80 backdrop-blur-sm sticky top-0 z-40">
                <div class="flex items-center justify-between px-6 py-4">
                    <div>
                        <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ $title ?? 'Admin Panel' }}
                        </h1>
                    </div>
                    <div class="hidden sm:flex sm:items-center sm:ms-6">
                        @php
                            $initials = collect(explode(' ', Auth::user()->name))
                                ->filter()
                                ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                ->take(2)
                                ->implode('');
                        @endphp
                        <x-dropdown align="right" width="64" contentClasses="py-1 bg-white/95 backdrop-blur-sm">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm hover:border-blue-300 hover:shadow-md focus:outline-none transition-all duration-200">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 text-sm font-bold text-white">
                                        {{ $initials }}
                                    </div>
                                    <div class="text-left leading-tight">
                                        <div class="font-semibold text-slate-800">{{ Auth::user()->name }}</div>
                                        <div class="text-xs text-slate-500">Administrator</div>
                                    </div>
                                    <svg class="fill-current h-4 w-4 text-slate-500"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="px-4 py-2 border-b border-slate-100">
                                    <p class="text-sm font-semibold text-slate-800">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
                                </div>

                                @if (Route::has('profile.edit'))
                                    <x-dropdown-link :href="route('profile.edit')">
                                        {{ __('Profile') }}
                                    </x-dropdown-link>
                                @endif

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="p-6 md:p-8">
                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>

</html>
