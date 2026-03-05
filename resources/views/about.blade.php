@extends('layouts.site')

@section('content')
    <div class="relative overflow-hidden">
        <!-- Hero Section -->
        <section class="relative min-h-screen flex items-center justify-center px-6 py-20 overflow-hidden">
            <!-- Background Elements -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div
                    class="absolute top-0 left-1/4 w-96 h-96 bg-gradient-to-br from-blue-400 to-transparent rounded-full blur-3xl opacity-20 dark:opacity-10 animate-float">
                </div>
                <div class="absolute top-1/3 right-1/4 w-80 h-80 bg-gradient-to-br from-purple-400 to-transparent rounded-full blur-3xl opacity-20 dark:opacity-10 animate-float"
                    style="animation-delay: 1s;"></div>
                <div class="absolute bottom-0 left-1/2 w-96 h-96 bg-gradient-to-br from-pink-400 to-transparent rounded-full blur-3xl opacity-20 dark:opacity-10 animate-float"
                    style="animation-delay: 2s;"></div>
            </div>

            <div class="relative z-10 max-w-6xl w-full">
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <!-- Text Content -->
                    <div>
                        <!-- Badge -->
                        <div class="mb-8 inline-block">
                            <span
                                class="px-4 py-2 text-sm font-semibold rounded-full border backdrop-blur-sm bg-gradient-to-r from-blue-500/10 to-purple-500/10 border-blue-500/20 text-blue-600 dark:text-blue-400">
                                👋 About Me
                            </span>
                        </div>

                        <!-- Main Headline -->
                        <h1 class="text-5xl md:text-6xl font-black mb-6 leading-tight">
                            <span
                                class="bg-clip-text text-transparent bg-gradient-to-r from-gray-900 via-blue-600 to-gray-900 dark:from-white dark:via-blue-400 dark:to-white">
                                Crafting Digital <br> Experiences
                            </span>
                        </h1>

                        <!-- Subtitle -->
                        <p class="text-lg text-gray-600 dark:text-gray-300 mb-8 leading-relaxed">
                            Hi! I'm a passionate full-stack developer and designer dedicated to creating beautiful,
                            functional, and user-centric digital solutions. With over 5 years of experience in web
                            development, I transform ideas into reality using modern technologies.
                        </p>

                        <!-- CTA -->
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="#journey"
                                class="group inline-flex items-center gap-3 px-10 py-5 font-bold rounded-xl text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:shadow-2xl hover:shadow-blue-500/50 hover:scale-105 transition-all duration-300">
                                Read My Story
                                <svg class="w-5 h-5 group-hover:translate-y-1 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                </svg>
                            </a>
                            <a href="#contact"
                                class="group inline-flex items-center gap-2 px-8 py-4 font-bold rounded-xl border-2 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white hover:border-blue-600 dark:hover:border-blue-400 hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 dark:hover:from-slate-900 dark:hover:to-slate-900 transition-all duration-300">
                                Get In Touch
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Profile Image Area -->
                    <div class="relative">
                        <div
                            class="relative w-full aspect-square rounded-3xl overflow-hidden bg-gradient-to-br from-blue-400 to-purple-600">
                            <!-- Placeholder for profile image -->
                            <div
                                class="w-full h-full bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-24 h-24 text-white/50 mx-auto mb-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    <p class="text-white/70 text-lg font-semibold">Profile Photo Coming Soon</p>
                                </div>
                            </div>

                            <!-- Decorative Border -->
                            <div class="absolute inset-0 rounded-3xl border-2 border-white/20"></div>

                            <!-- Floating Background -->
                            <div
                                class="absolute -bottom-20 -right-20 w-40 h-40 bg-white/10 rounded-full blur-3xl animate-float">
                            </div>
                            <div class="absolute -top-20 -left-20 w-40 h-40 bg-white/10 rounded-full blur-3xl animate-float"
                                style="animation-delay: 1s;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Journey Section -->
        <section id="journey"
            class="relative py-24 px-6 bg-gradient-to-b from-white to-gray-50 dark:from-slate-950 dark:to-slate-900">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-black mb-6 text-gray-900 dark:text-white">
                        My Journey
                    </h2>
                    <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                        From curious learner to professional developer, here's how my career evolved.
                    </p>
                </div>

                <!-- Timeline -->
                <div class="relative">
                    <!-- Timeline Line -->
                    <div
                        class="absolute left-1/2 transform -translate-x-1/2 w-1 h-full bg-gradient-to-b from-blue-600 via-purple-600 to-pink-600 opacity-20">
                    </div>

                    <div class="space-y-12">
                        <!-- Timeline Item 1 -->
                        <div class="relative grid md:grid-cols-2 gap-8 items-center">
                            <div class="md:text-right">
                                <div
                                    class="inline-block px-4 py-2 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 font-semibold text-sm mb-4">
                                    2019
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Started Web Development
                                </h3>
                                <p class="text-gray-600 dark:text-gray-400">
                                    Began my journey learning HTML, CSS, and JavaScript. Built my first projects and
                                    discovered my passion for creating beautiful web experiences.
                                </p>
                            </div>
                            <div class="flex justify-center md:justify-start">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-600 to-purple-600 flex items-center justify-center text-white font-bold text-lg ring-4 ring-white dark:ring-slate-950">
                                    1
                                </div>
                            </div>
                        </div>

                        <!-- Timeline Item 2 -->
                        <div class="relative grid md:grid-cols-2 gap-8 items-center">
                            <div class="flex justify-center md:justify-end order-2 md:order-1">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-600 to-pink-600 flex items-center justify-center text-white font-bold text-lg ring-4 ring-white dark:ring-slate-950">
                                    2
                                </div>
                            </div>
                            <div class="order-1 md:order-2">
                                <div
                                    class="inline-block px-4 py-2 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 font-semibold text-sm mb-4">
                                    2020
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Mastered Laravel & Backend
                                </h3>
                                <p class="text-gray-600 dark:text-gray-400">
                                    Deepened my skills in Laravel, PHP, and database design. Started building full-stack
                                    applications and learned about API design patterns.
                                </p>
                            </div>
                        </div>

                        <!-- Timeline Item 3 -->
                        <div class="relative grid md:grid-cols-2 gap-8 items-center">
                            <div class="md:text-right">
                                <div
                                    class="inline-block px-4 py-2 rounded-full bg-pink-100 dark:bg-pink-900/30 text-pink-600 dark:text-pink-400 font-semibold text-sm mb-4">
                                    2022
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Specialized in Modern
                                    Frontend</h3>
                                <p class="text-gray-600 dark:text-gray-400">
                                    Mastered React and Vue.js, discovered Tailwind CSS, and became proficient in creating
                                    responsive, accessible user interfaces.
                                </p>
                            </div>
                            <div class="flex justify-center md:justify-start">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-r from-pink-600 to-rose-600 flex items-center justify-center text-white font-bold text-lg ring-4 ring-white dark:ring-slate-950">
                                    3
                                </div>
                            </div>
                        </div>

                        <!-- Timeline Item 4 -->
                        <div class="relative grid md:grid-cols-2 gap-8 items-center">
                            <div class="flex justify-center md:justify-end order-2 md:order-1">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-r from-rose-600 to-orange-600 flex items-center justify-center text-white font-bold text-lg ring-4 ring-white dark:ring-slate-950">
                                    4
                                </div>
                            </div>
                            <div class="order-1 md:order-2">
                                <div
                                    class="inline-block px-4 py-2 rounded-full bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 font-semibold text-sm mb-4">
                                    2024 - Present
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Full-Stack Excellence</h3>
                                <p class="text-gray-600 dark:text-gray-400">
                                    Now delivering comprehensive full-stack solutions with expertise in design, development,
                                    DevOps, and user experience. Continuously learning and growing.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Expertise Section -->
        <section class="relative py-24 px-6 bg-gradient-to-b from-gray-50 to-white dark:from-slate-900 dark:to-slate-950">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-black mb-6 text-gray-900 dark:text-white">
                        What I Bring
                    </h2>
                    <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                        A unique combination of skills, mindset, and experience.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Technical Skills -->
                    <div
                        class="p-8 rounded-2xl border border-gray-200/50 dark:border-slate-800/50 bg-white dark:bg-slate-900/50 hover:border-blue-500/50 dark:hover:border-blue-500/50 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="text-5xl mb-4">💻</div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Technical Expertise</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">
                            Deep knowledge in modern web technologies, frameworks, and best practices. Always learning and
                            staying updated with industry trends.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full"></span>
                                Full-stack development
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full"></span>
                                Database architecture
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full"></span>
                                DevOps & deployment
                            </li>
                        </ul>
                    </div>

                    <!-- Design Thinking -->
                    <div
                        class="p-8 rounded-2xl border border-gray-200/50 dark:border-slate-800/50 bg-white dark:bg-slate-900/50 hover:border-purple-500/50 dark:hover:border-purple-500/50 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="text-5xl mb-4">🎨</div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Design Thinking</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">
                            User-centric approach to problem solving. Creating beautiful interfaces that are intuitive,
                            accessible, and delightful to use.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full"></span>
                                UI/UX design
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full"></span>
                                Accessibility (A11y)
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full"></span>
                                User research
                            </li>
                        </ul>
                    </div>

                    <!-- Problem Solving -->
                    <div
                        class="p-8 rounded-2xl border border-gray-200/50 dark:border-slate-800/50 bg-white dark:bg-slate-900/50 hover:border-pink-500/50 dark:hover:border-pink-500/50 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="text-5xl mb-4">🚀</div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Problem Solving</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">
                            Strategic thinker who breaks down complex problems and delivers elegant solutions. Passionate
                            about continuous improvement.
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-gradient-to-r from-pink-600 to-orange-600 rounded-full"></span>
                                Critical thinking
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-gradient-to-r from-pink-600 to-orange-600 rounded-full"></span>
                                Code optimization
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-gradient-to-r from-pink-600 to-orange-600 rounded-full"></span>
                                Team collaboration
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="relative py-24 px-6 overflow-hidden">
            <!-- Gradient Background -->
            <div
                class="absolute inset-0 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 dark:from-blue-900 dark:via-purple-900 dark:to-pink-900">
            </div>

            <!-- Animated Background -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute top-1/2 left-1/4 w-64 h-64 bg-white/10 rounded-full blur-3xl animate-float"></div>
                <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-white/5 rounded-full blur-3xl animate-float"
                    style="animation-delay: 1s;"></div>
            </div>

            <div class="relative z-10 max-w-3xl mx-auto text-center">
                <h2 class="text-5xl md:text-6xl font-black text-white mb-6">
                    Let's Connect
                </h2>
                <p class="text-xl text-blue-100 mb-10">
                    I'd love to hear about your project and see how I can contribute to its success.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('contact') }}"
                        class="group inline-flex items-center gap-3 px-10 py-5 font-bold rounded-xl text-white bg-white/20 border border-white/30 backdrop-blur-sm hover:bg-white/30 hover:border-white/50 transition-all duration-300">
                        📧 Send Email
                    </a>
                    <a href="#"
                        class="group inline-flex items-center gap-3 px-10 py-5 font-bold rounded-xl text-blue-600 bg-white hover:shadow-2xl hover:shadow-blue-500/50 hover:scale-105 transition-all duration-300">
                        💼 Connect on LinkedIn
                    </a>
                </div>
            </div>
        </section>
    </div>
@endsection
