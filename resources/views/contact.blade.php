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
                        ✉️ Let’s Connect
                    </span>
                </div>

                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black mb-8 leading-tight">
                    <span
                        class="bg-clip-text text-transparent bg-gradient-to-r from-gray-900 via-blue-600 to-gray-900 dark:from-white dark:via-blue-400 dark:to-white">
                        Ready to Build
                    </span>
                    <br>
                    <span
                        class="bg-clip-text text-transparent bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 dark:from-blue-400 dark:via-purple-400 dark:to-pink-400">
                        Something Great?
                    </span>
                </h1>

                <p class="text-xl md:text-2xl text-gray-600 dark:text-gray-300 mb-12 leading-relaxed max-w-2xl mx-auto">
                    Share your idea, timeline, and goals. I’m available for freelance work, collaborations, and full-time
                    opportunities.
                </p>

                <a href="#contact-options"
                    class="group inline-flex items-center gap-3 px-10 py-5 font-bold text-lg rounded-xl text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:shadow-2xl hover:shadow-blue-500/50 hover:scale-105 transition-all duration-300">
                    Contact Options
                    <svg class="w-6 h-6 group-hover:translate-y-1 transition-transform" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </a>
            </div>
        </section>

        <section id="contact-options"
            class="relative py-24 px-6 bg-gradient-to-b from-white to-gray-50 dark:from-slate-950 dark:to-slate-900">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-black mb-6 text-gray-900 dark:text-white">
                        Choose Your Preferred Channel
                    </h2>
                    <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                        Pick the communication channel you prefer and I’ll get back to you as soon as possible.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8 mb-16">
                    <a href="mailto:hello@example.com"
                        class="group relative p-8 rounded-2xl border border-gray-200/50 dark:border-slate-800/50 bg-white dark:bg-slate-900/50 overflow-hidden hover:border-blue-500/50 dark:hover:border-blue-500/50 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div
                            class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-blue-500/10 to-purple-500/10 transition-opacity duration-500">
                        </div>
                        <div class="relative z-10">
                            <div class="text-5xl mb-4">📧</div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Email</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">For project briefs and formal collaboration
                                discussions.</p>
                            <p class="font-semibold text-blue-600 dark:text-blue-400">hello@example.com</p>
                        </div>
                    </a>

                    <a href="https://www.linkedin.com" target="_blank" rel="noopener noreferrer"
                        class="group relative p-8 rounded-2xl border border-gray-200/50 dark:border-slate-800/50 bg-white dark:bg-slate-900/50 overflow-hidden hover:border-purple-500/50 dark:hover:border-purple-500/50 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div
                            class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-purple-500/10 to-fuchsia-500/10 transition-opacity duration-500">
                        </div>
                        <div class="relative z-10">
                            <div class="text-5xl mb-4">💼</div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">LinkedIn</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">For networking, professional opportunities, and
                                quick introductions.</p>
                            <p class="font-semibold text-purple-600 dark:text-purple-400">Visit Profile</p>
                        </div>
                    </a>

                    <a href="https://github.com" target="_blank" rel="noopener noreferrer"
                        class="group relative p-8 rounded-2xl border border-gray-200/50 dark:border-slate-800/50 bg-white dark:bg-slate-900/50 overflow-hidden hover:border-pink-500/50 dark:hover:border-pink-500/50 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div
                            class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-pink-500/10 to-orange-500/10 transition-opacity duration-500">
                        </div>
                        <div class="relative z-10">
                            <div class="text-5xl mb-4">🧑‍💻</div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">GitHub</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">For technical review, code samples, and
                                engineering collaboration.</p>
                            <p class="font-semibold text-pink-600 dark:text-pink-400">View Repositories</p>
                        </div>
                    </a>
                </div>

                <div
                    class="p-8 md:p-10 rounded-2xl border border-gray-200/50 dark:border-slate-800/50 bg-white dark:bg-slate-900/50">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Collaboration Scope</h3>
                    <div class="grid md:grid-cols-3 gap-6 text-sm">
                        <div>
                            <p class="font-semibold text-gray-900 dark:text-white mb-2">Project Types</p>
                            <p class="text-gray-600 dark:text-gray-400">Web apps, dashboards, portfolio sites, content
                                platforms.</p>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900 dark:text-white mb-2">Engagement</p>
                            <p class="text-gray-600 dark:text-gray-400">Freelance, contract, product collaboration,
                                long-term roles.</p>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900 dark:text-white mb-2">Response Time</p>
                            <p class="text-gray-600 dark:text-gray-400">Typically within 24-48 hours on business days.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
