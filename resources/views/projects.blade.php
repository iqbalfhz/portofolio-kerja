@extends('layouts.site')

@section('content')
    <div class="relative overflow-hidden">
        <section class="relative min-h-screen flex items-center justify-center px-6 py-20 overflow-hidden">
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
                <div class="mb-8 inline-block">
                    <span
                        class="px-4 py-2 text-sm font-semibold rounded-full border backdrop-blur-sm bg-gradient-to-r from-blue-500/10 to-purple-500/10 border-blue-500/20 text-blue-600 dark:text-blue-400">
                        🎯 Selected Projects
                    </span>
                </div>

                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black mb-8 leading-tight">
                    <span
                        class="bg-clip-text text-transparent bg-gradient-to-r from-gray-900 via-blue-600 to-gray-900 dark:from-white dark:via-blue-400 dark:to-white">
                        Projects That
                    </span>
                    <br>
                    <span
                        class="bg-clip-text text-transparent bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 dark:from-blue-400 dark:via-purple-400 dark:to-pink-400">
                        Deliver Impact
                    </span>
                </h1>

                <p class="text-xl md:text-2xl text-gray-600 dark:text-gray-300 mb-12 leading-relaxed max-w-2xl mx-auto">
                    A curated collection of work focused on business value, clean architecture, and polished user
                    experience.
                </p>

                <a href="#project-list"
                    class="group inline-flex items-center gap-3 px-10 py-5 font-bold text-lg rounded-xl text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:shadow-2xl hover:shadow-blue-500/50 hover:scale-105 transition-all duration-300">
                    Explore Projects
                    <svg class="w-6 h-6 group-hover:translate-y-1 transition-transform" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </a>
            </div>
        </section>

        <section id="project-list"
            class="relative py-24 px-6 bg-gradient-to-b from-white to-gray-50 dark:from-slate-950 dark:to-slate-900">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-black mb-6 text-gray-900 dark:text-white">
                        Featured Case Studies
                    </h2>
                    <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                        End-to-end project snapshots from strategy to deployment.
                    </p>
                </div>

                @php
                    $projects = [
                        [
                            'title' => 'Personal Portfolio Platform',
                            'domain' => 'Branding / Web Presence',
                            'summary' =>
                                'Designed and developed a modern portfolio website with dynamic content, responsive layouts, and a clear hiring-focused narrative.',
                            'stack' => ['Laravel', 'Blade', 'Tailwind CSS', 'Vite'],
                            'result' =>
                                'Improved clarity of personal branding and increased recruiter engagement with polished UX.',
                        ],
                        [
                            'title' => 'Content Management Blog Module',
                            'domain' => 'Publishing / SEO',
                            'summary' =>
                                'Built a full blog system with category/tag management, rich text editing, and a clean reading experience.',
                            'stack' => ['Laravel', 'Eloquent', 'Quill', 'Pest'],
                            'result' =>
                                'Enabled fast content publishing workflow with maintainable structure and scalable routes.',
                        ],
                        [
                            'title' => 'Admin Workflow Dashboard',
                            'domain' => 'Operations / Internal Tools',
                            'summary' =>
                                'Created secure admin flows for post, category, and tag management with role-based access controls.',
                            'stack' => ['Laravel Auth', 'Middleware', 'Blade Components'],
                            'result' => 'Reduced manual maintenance overhead and improved content governance.',
                        ],
                        [
                            'title' => 'UI System Refinement',
                            'domain' => 'Design System / Frontend',
                            'summary' =>
                                'Refactored interface styles into a cohesive visual language with gradients, motion, and accessibility-friendly contrast.',
                            'stack' => ['Tailwind CSS', 'Custom Animations', 'Responsive Design'],
                            'result' => 'Delivered consistent modern look and better visual hierarchy across pages.',
                        ],
                    ];
                @endphp

                <div class="grid md:grid-cols-2 gap-8">
                    @foreach ($projects as $project)
                        <article
                            class="group relative p-8 rounded-2xl border border-gray-200/50 dark:border-slate-800/50 bg-white dark:bg-slate-900/50 overflow-hidden hover:border-blue-500/50 dark:hover:border-blue-500/50 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                            <div
                                class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-blue-500/10 to-purple-500/10 transition-opacity duration-500">
                            </div>

                            <div class="relative z-10">
                                <p class="text-sm font-semibold text-blue-600 dark:text-blue-400 mb-3">
                                    {{ $project['domain'] }}</p>
                                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">{{ $project['title'] }}
                                </h3>
                                <p class="text-gray-600 dark:text-gray-400 mb-6 leading-relaxed">{{ $project['summary'] }}
                                </p>

                                <div class="mb-6">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Tech Stack</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($project['stack'] as $item)
                                            <span
                                                class="px-3 py-1 text-xs font-semibold rounded-full bg-gradient-to-r from-blue-500/10 to-purple-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20">
                                                {{ $item }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>

                                <div
                                    class="p-4 rounded-xl bg-gray-50 dark:bg-slate-800/60 border border-gray-200/60 dark:border-slate-700/60">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white mb-1">Outcome</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $project['result'] }}</p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section
            class="relative py-24 px-6 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 dark:from-blue-900 dark:via-purple-900 dark:to-pink-900 overflow-hidden">
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute top-1/2 left-1/4 w-64 h-64 bg-white/10 rounded-full blur-3xl animate-float"></div>
                <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-white/5 rounded-full blur-3xl animate-float"
                    style="animation-delay: 1s;"></div>
            </div>

            <div class="relative z-10 max-w-3xl mx-auto text-center">
                <h2 class="text-5xl md:text-6xl font-black text-white mb-6 leading-tight">
                    Have a Project in Mind?
                </h2>
                <p class="text-xl text-blue-100 mb-10 leading-relaxed">
                    Let’s collaborate to build a product that looks great, performs fast, and solves real problems.
                </p>
                <a href="{{ route('contact') }}"
                    class="group inline-flex items-center gap-3 px-10 py-5 font-bold text-lg rounded-xl text-blue-600 bg-white hover:shadow-2xl hover:shadow-blue-500/50 hover:scale-110 transition-all duration-300">
                    Start a Conversation
                    <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6">
                        </path>
                    </svg>
                </a>
            </div>
        </section>
    </div>
@endsection
