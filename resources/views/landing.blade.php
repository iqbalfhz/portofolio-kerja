@extends('layouts.site')

@section('content')
    <div class="relative overflow-hidden">
        <!-- Hero Section -->
        <section class="relative min-h-screen flex items-center justify-center px-6 py-20 overflow-hidden">
            <!-- Background Gradient Elements -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div
                    class="absolute top-0 left-1/4 w-96 h-96 bg-gradient-to-br from-blue-400 to-transparent rounded-full blur-3xl opacity-20 dark:opacity-10 animate-float">
                </div>
                <div class="absolute top-1/3 right-1/4 w-80 h-80 bg-gradient-to-br from-purple-400 to-transparent rounded-full blur-3xl opacity-20 dark:opacity-10 animate-float"
                    style="animation-delay: 1s;"></div>
                <div class="absolute bottom-0 left-1/2 w-96 h-96 bg-gradient-to-br from-pink-400 to-transparent rounded-full blur-3xl opacity-20 dark:opacity-10 animate-float"
                    style="animation-delay: 2s;"></div>
            </div>

            <div class="relative z-10 max-w-4xl w-full text-center">
                <!-- Badge -->
                <div class="mb-8 inline-block">
                    <span
                        class="px-4 py-2 text-sm font-semibold rounded-full border backdrop-blur-sm bg-gradient-to-r from-blue-500/10 to-purple-500/10 border-blue-500/20 text-blue-600 dark:text-blue-400">
                        ✨ Welcome to My Portfolio
                    </span>
                </div>

                <!-- Main Headline -->
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black mb-8 leading-tight">
                    <span
                        class="bg-clip-text text-transparent bg-gradient-to-r from-gray-900 via-blue-600 to-gray-900 dark:from-white dark:via-blue-400 dark:to-white">
                        Design & Code
                    </span>
                    <br>
                    <span
                        class="bg-clip-text text-transparent bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 dark:from-blue-400 dark:via-purple-400 dark:to-pink-400">
                        in Perfect Harmony
                    </span>
                </h1>

                <!-- Subtitle -->
                <p class="text-xl md:text-2xl text-gray-600 dark:text-gray-300 mb-12 leading-relaxed max-w-2xl mx-auto">
                    Passionate developer & designer crafting beautiful, high-performance digital experiences. Let's build
                    something extraordinary together.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('blog.index') }}"
                        class="group relative px-8 py-4 font-bold text-white rounded-xl overflow-hidden bg-gradient-to-r from-blue-600 to-purple-600 hover:shadow-2xl hover:shadow-blue-500/50 hover:scale-105 transition-all duration-300">
                        <span class="relative z-10 flex items-center gap-2 justify-center">📝 Read My Blog</span>
                        <div
                            class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-r from-purple-600 to-pink-600 transition-opacity duration-300">
                        </div>
                    </a>

                    <a href="#portfolio"
                        class="group px-8 py-4 font-bold text-gray-900 rounded-xl border-2 border-gray-300 dark:text-white dark:border-gray-600 hover:border-blue-600 dark:hover:border-blue-400 hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 dark:hover:from-slate-900 dark:hover:to-slate-900 hover:scale-105 transition-all duration-300">
                        🚀 View My Work
                    </a>
                </div>

                <!-- Scroll Indicator -->
                <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-float">
                    <svg class="w-6 h-6 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </div>
            </div>
        </section>

        <!-- Featured Blog Posts Section -->
        <section
            class="relative py-24 px-6 bg-gradient-to-b from-white via-blue-50/30 to-white dark:from-slate-950 dark:via-blue-950/20 dark:to-slate-950">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h2
                        class="text-5xl md:text-6xl font-black mb-6 bg-clip-text text-transparent bg-gradient-to-r from-gray-900 to-blue-600 dark:from-white dark:to-blue-400">
                        Latest Articles
                    </h2>
                    <p class="text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                        Insights and stories about web development, design patterns, and the latest technologies.
                    </p>
                </div>

                @php
                    $posts = \App\Models\BlogPost::published()->latest('published_at')->limit(3)->get();
                @endphp

                @if ($posts->count() > 0)
                    <div class="grid lg:grid-cols-3 gap-8 mb-12">
                        @foreach ($posts as $post)
                            <article
                                class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 shadow-lg border border-gray-200/50 dark:border-slate-800/50 hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                                <!-- Card Background Gradient -->
                                <div
                                    class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-blue-500/5 via-blue-500/5 to-purple-500/5 transition-opacity duration-500">
                                </div>

                                <!-- Image -->
                                @if ($post->cover_image)
                                    <div
                                        class="relative h-48 overflow-hidden bg-gradient-to-br from-gray-200 to-gray-300 dark:from-slate-800 dark:to-slate-700">
                                        <img src="{{ asset('storage/' . $post->cover_image) }}" alt="{{ $post->title }}"
                                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                        <div
                                            class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent group-hover:from-black/40 transition-all duration-500">
                                        </div>
                                    </div>
                                @else
                                    <div
                                        class="h-48 bg-gradient-to-br from-blue-400 to-purple-400 flex items-center justify-center">
                                        <span class="text-4xl">📄</span>
                                    </div>
                                @endif

                                <!-- Content -->
                                <div class="relative z-10 p-7">
                                    <div class="flex items-center justify-between mb-4">
                                        <span
                                            class="text-xs font-bold px-3 py-1 rounded-full border bg-gradient-to-r from-blue-500/10 to-purple-500/10 border-blue-500/20 text-blue-600 dark:text-blue-400">
                                            {{ $post->category->name }}
                                        </span>
                                        <span class="text-xs font-medium text-gray-500 dark:text-gray-500">
                                            {{ $post->published_at->format('M d, Y') }}
                                        </span>
                                    </div>

                                    <h3
                                        class="text-xl font-bold text-gray-900 dark:text-white mb-3 line-clamp-3 group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r group-hover:from-blue-600 group-hover:to-purple-600 transition-all duration-300">
                                        <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                    </h3>

                                    <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2 mb-6 leading-relaxed">
                                        {{ $post->excerpt }}
                                    </p>

                                    <a href="{{ route('blog.show', $post->slug) }}"
                                        class="inline-flex items-center gap-2 font-bold text-blue-600 dark:text-blue-400 hover:gap-3 transition-all duration-300">
                                        Read Article
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="text-center">
                        <a href="{{ route('blog.index') }}"
                            class="group inline-flex items-center gap-2 px-8 py-4 font-bold rounded-xl border-2 border-blue-600 dark:border-blue-400 text-blue-600 dark:text-blue-400 hover:text-white dark:hover:text-white hover:bg-gradient-to-r hover:from-blue-600 hover:to-purple-600 hover:border-transparent transition-all duration-300">
                            View All Articles
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <!-- Portfolio Highlights Section -->
        <section id="portfolio"
            class="relative py-24 px-6 bg-gradient-to-b from-white to-gray-50 dark:from-slate-950 dark:to-slate-900">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h2
                        class="text-5xl md:text-6xl font-black mb-6 bg-clip-text text-transparent bg-gradient-to-r from-gray-900 to-blue-600 dark:from-white dark:to-blue-400">
                        Featured Work
                    </h2>
                    <p class="text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                        A showcase of selected projects and technical achievements.
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-8">
                    @php
                        $projects = [
                            [
                                'icon' => '🚀',
                                'title' => 'Full Stack Web Apps',
                                'desc' => 'Modern applications built with Laravel, React, and Tailwind CSS',
                            ],
                            [
                                'icon' => '🎨',
                                'title' => 'UI/UX Design',
                                'desc' => 'Beautiful, user-centric interfaces with seamless interactions',
                            ],
                            [
                                'icon' => '⚡',
                                'title' => 'Performance',
                                'desc' => 'Optimized solutions focused on speed and efficiency',
                            ],
                            [
                                'icon' => '🔧',
                                'title' => 'Problem Solving',
                                'desc' => 'Strategic solutions to complex technical challenges',
                            ],
                        ];
                    @endphp

                    @foreach ($projects as $project)
                        <div
                            class="group relative p-8 rounded-2xl border border-gray-200/50 dark:border-slate-800/50 bg-white dark:bg-slate-900/50 overflow-hidden hover:border-blue-500/50 dark:hover:border-blue-500/50 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                            <!-- Background Gradient -->
                            <div
                                class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-blue-500/10 to-purple-500/10 transition-opacity duration-500">
                            </div>

                            <!-- Content -->
                            <div class="relative z-10">
                                <div class="text-5xl mb-4 group-hover:scale-125 transition-transform duration-300">
                                    {{ $project['icon'] }}</div>
                                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">{{ $project['title'] }}
                                </h3>
                                <p class="text-gray-600 dark:text-gray-400 leading-relaxed">{{ $project['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Explore Section -->
        <section class="relative py-24 px-6 bg-gradient-to-b from-gray-50 to-white dark:from-slate-900 dark:to-slate-950">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h2
                        class="text-5xl md:text-6xl font-black mb-6 bg-clip-text text-transparent bg-gradient-to-r from-gray-900 to-blue-600 dark:from-white dark:to-blue-400">
                        Explore Portfolio
                    </h2>
                    <p class="text-xl text-gray-600 dark:text-gray-400">
                        Different sections of my digital portfolio
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Blog Section (Active) -->
                    <a href="{{ route('blog.index') }}"
                        class="group relative p-8 rounded-2xl border-2 border-blue-600/50 dark:border-blue-500/50 bg-gradient-to-br from-blue-50/50 to-purple-50/50 dark:from-blue-950/20 dark:to-purple-950/20 overflow-hidden hover:border-blue-600 dark:hover:border-blue-400 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div
                            class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-blue-500/5 to-purple-500/5 transition-opacity duration-500">
                        </div>
                        <div class="relative z-10">
                            <h3
                                class="text-2xl font-bold text-gray-900 dark:text-white mb-2 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                📚 Blog</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">
                                Read articles about web development, design principles, and technology trends.
                            </p>
                            <span class="inline-flex items-center gap-2 font-bold text-blue-600 dark:text-blue-400">
                                Read Articles
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </span>
                        </div>
                    </a>

                    <!-- About Section (Active) -->
                    <a href="{{ route('about') }}"
                        class="group relative p-8 rounded-2xl border-2 border-yellow-600/50 dark:border-yellow-500/50 bg-gradient-to-br from-yellow-50/50 to-amber-50/50 dark:from-yellow-950/20 dark:to-amber-950/20 overflow-hidden hover:border-yellow-600 dark:hover:border-yellow-400 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div
                            class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-yellow-500/5 to-amber-500/5 transition-opacity duration-500">
                        </div>
                        <div class="relative z-10">
                            <h3
                                class="text-2xl font-bold text-gray-900 dark:text-white mb-2 group-hover:text-yellow-600 dark:group-hover:text-yellow-400 transition-colors">
                                👤 About</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">
                                Learn more about my background, skills, and professional experiences.
                            </p>
                            <span class="inline-flex items-center gap-2 font-bold text-yellow-600 dark:text-yellow-400">
                                Read My Story
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </span>
                        </div>
                    </a>

                    <!-- Skills Section (Active) -->
                    <a href="{{ route('skills') }}"
                        class="group relative p-8 rounded-2xl border-2 border-green-600/50 dark:border-green-500/50 bg-gradient-to-br from-green-50/50 to-emerald-50/50 dark:from-green-950/20 dark:to-emerald-950/20 overflow-hidden hover:border-green-600 dark:hover:border-green-400 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div
                            class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-green-500/5 to-emerald-500/5 transition-opacity duration-500">
                        </div>
                        <div class="relative z-10">
                            <h3
                                class="text-2xl font-bold text-gray-900 dark:text-white mb-2 group-hover:text-green-600 dark:group-hover:text-green-400 transition-colors">
                                🚀 Skills</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">
                                Explore my technical skills and proficiencies in web development.
                            </p>
                            <span class="inline-flex items-center gap-2 font-bold text-green-600 dark:text-green-400">
                                View Skills
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </span>
                        </div>
                    </a>

                    <!-- Projects Section (Active) -->
                    <a href="{{ route('projects') }}"
                        class="group relative p-8 rounded-2xl border-2 border-purple-600/50 dark:border-purple-500/50 bg-gradient-to-br from-purple-50/50 to-fuchsia-50/50 dark:from-purple-950/20 dark:to-fuchsia-950/20 overflow-hidden hover:border-purple-600 dark:hover:border-purple-400 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div
                            class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-purple-500/5 to-fuchsia-500/5 transition-opacity duration-500">
                        </div>
                        <div class="relative z-10">
                            <h3
                                class="text-2xl font-bold text-gray-900 dark:text-white mb-2 group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors">
                                🎯 Projects</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">
                                Detailed showcase and case studies of my portfolio projects.
                            </p>
                            <span class="inline-flex items-center gap-2 font-bold text-purple-600 dark:text-purple-400">
                                View Projects
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </span>
                        </div>
                    </a>

                    <!-- Contact Section (Active) -->
                    <a href="{{ route('contact') }}"
                        class="group relative p-8 rounded-2xl border-2 border-pink-600/50 dark:border-pink-500/50 bg-gradient-to-br from-pink-50/50 to-rose-50/50 dark:from-pink-950/20 dark:to-rose-950/20 overflow-hidden hover:border-pink-600 dark:hover:border-pink-400 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div
                            class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-pink-500/5 to-rose-500/5 transition-opacity duration-500">
                        </div>
                        <div class="relative z-10">
                            <h3
                                class="text-2xl font-bold text-gray-900 dark:text-white mb-2 group-hover:text-pink-600 dark:group-hover:text-pink-400 transition-colors">
                                ✉️ Contact</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">
                                Get in touch for collaborations and project inquiries.
                            </p>
                            <span class="inline-flex items-center gap-2 font-bold text-pink-600 dark:text-pink-400">
                                Contact Me
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </span>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <!-- Skills Section -->
        <section class="relative py-24 px-6 bg-gradient-to-b from-white to-gray-50 dark:from-slate-950 dark:to-slate-900">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h2
                        class="text-5xl md:text-6xl font-black mb-6 bg-clip-text text-transparent bg-gradient-to-r from-gray-900 to-blue-600 dark:from-white dark:to-blue-400">
                        Skills & Technologies
                    </h2>
                    <p class="text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                        Expertise in modern web development and design tools.
                    </p>
                </div>

                @php
                    $skills = [
                        [
                            'category' => 'Frontend',
                            'icon' => '🎨',
                            'items' => ['React', 'Vue.js', 'Tailwind CSS', 'Alpine.js', 'SASS'],
                        ],
                        [
                            'category' => 'Backend',
                            'icon' => '⚙️',
                            'items' => ['Laravel', 'PHP', 'MySQL', 'PostgreSQL', 'API Design'],
                        ],
                        [
                            'category' => 'Tools & DevOps',
                            'icon' => '🔧',
                            'items' => ['Git', 'Docker', 'Linux', 'AWS', 'CI/CD'],
                        ],
                        [
                            'category' => 'Design',
                            'icon' => '✨',
                            'items' => ['UI/UX Design', 'Figma', 'Responsive Design', 'Web Animation', 'Accessibility'],
                        ],
                    ];
                @endphp

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                    @foreach ($skills as $skill)
                        <div
                            class="group relative p-6 rounded-2xl border border-gray-200/50 dark:border-slate-800/50 bg-white dark:bg-slate-900/50 overflow-hidden hover:border-blue-500/50 dark:hover:border-blue-500/50 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                            <!-- Background Gradient -->
                            <div
                                class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-blue-500/10 to-purple-500/10 transition-opacity duration-500">
                            </div>

                            <!-- Content -->
                            <div class="relative z-10">
                                <div class="text-4xl mb-3">{{ $skill['icon'] }}</div>
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">{{ $skill['category'] }}
                                </h3>
                                <ul class="space-y-2">
                                    @foreach ($skill['items'] as $item)
                                        <li class="text-sm text-gray-600 dark:text-gray-400 flex items-center gap-2">
                                            <span
                                                class="w-1.5 h-1.5 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full"></span>
                                            {{ $item }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center">
                    <a href="{{ route('skills') }}"
                        class="group inline-flex items-center gap-2 px-8 py-4 font-bold rounded-xl border-2 border-blue-600 dark:border-blue-400 text-blue-600 dark:text-blue-400 hover:text-white dark:hover:text-white hover:bg-gradient-to-r hover:from-blue-600 hover:to-purple-600 hover:border-transparent transition-all duration-300">
                        View All Skills
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="relative py-24 px-6 overflow-hidden">
            <!-- Gradient Background -->
            <div
                class="absolute inset-0 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 dark:from-blue-900 dark:via-purple-900 dark:to-pink-900 opacity-95">
            </div>

            <!-- Animated Background Elements -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute top-1/2 left-1/4 w-64 h-64 bg-white/10 rounded-full blur-3xl animate-float"></div>
                <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-white/5 rounded-full blur-3xl animate-float"
                    style="animation-delay: 1s;"></div>
            </div>

            <div class="relative z-10 max-w-3xl mx-auto text-center">
                <h2 class="text-5xl md:text-6xl font-black text-white mb-6 leading-tight">
                    Let's Build Something<br>Amazing Together
                </h2>
                <p class="text-xl text-blue-100 mb-10 leading-relaxed">
                    Have an exciting project in mind? I'd love to collaborate and bring your vision to life with
                    cutting-edge technology and thoughtful design.
                </p>
                <a href="{{ route('contact') }}"
                    class="group inline-flex items-center gap-3 px-10 py-5 font-bold text-lg rounded-xl text-blue-600 bg-white hover:shadow-2xl hover:shadow-blue-500/50 hover:scale-110 transition-all duration-300">
                    Get In Touch
                    <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
            </div>
        </section>
    </div>
@endsection
