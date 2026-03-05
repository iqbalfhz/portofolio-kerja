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

            <div class="relative z-10 max-w-4xl w-full text-center">
                <!-- Badge -->
                <div class="mb-8 inline-block">
                    <span
                        class="px-4 py-2 text-sm font-semibold rounded-full border backdrop-blur-sm bg-gradient-to-r from-blue-500/10 to-purple-500/10 border-blue-500/20 text-blue-600 dark:text-blue-400">
                        🚀 Technical Expertise
                    </span>
                </div>

                <!-- Main Headline -->
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black mb-8 leading-tight">
                    <span
                        class="bg-clip-text text-transparent bg-gradient-to-r from-gray-900 via-blue-600 to-gray-900 dark:from-white dark:via-blue-400 dark:to-white">
                        Skills &
                    </span>
                    <br>
                    <span
                        class="bg-clip-text text-transparent bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 dark:from-blue-400 dark:via-purple-400 dark:to-pink-400">
                        Proficiencies
                    </span>
                </h1>

                <!-- Subtitle -->
                <p class="text-xl md:text-2xl text-gray-600 dark:text-gray-300 mb-12 leading-relaxed max-w-2xl mx-auto">
                    A comprehensive overview of my technical skills, tools, and expertise in modern web development and
                    design.
                </p>

                <!-- CTA -->
                <a href="#skills-grid"
                    class="group inline-flex items-center gap-3 px-10 py-5 font-bold text-lg rounded-xl text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:shadow-2xl hover:shadow-blue-500/50 hover:scale-105 transition-all duration-300">
                    Explore Skills
                    <svg class="w-6 h-6 group-hover:translate-y-1 transition-transform" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </a>
            </div>
        </section>

        <!-- Skills Grid Section -->
        <section id="skills-grid"
            class="relative py-24 px-6 bg-gradient-to-b from-white to-gray-50 dark:from-slate-950 dark:to-slate-900">
            <div class="max-w-6xl mx-auto">
                @php
                    $skillCategories = [
                        [
                            'title' => 'Frontend Development',
                            'icon' => '🎨',
                            'color' => 'blue',
                            'skills' => [
                                ['name' => 'React', 'level' => 'Advanced', 'exp' => '2+ years'],
                                ['name' => 'Vue.js', 'level' => 'Advanced', 'exp' => '2+ years'],
                                ['name' => 'Tailwind CSS', 'level' => 'Expert', 'exp' => '3+ years'],
                                ['name' => 'Alpine.js', 'level' => 'Intermediate', 'exp' => '1+ year'],
                                ['name' => 'HTML5 & CSS3', 'level' => 'Expert', 'exp' => '5+ years'],
                                ['name' => 'JavaScript (ES6+)', 'level' => 'Advanced', 'exp' => '4+ years'],
                            ],
                        ],
                        [
                            'title' => 'Backend Development',
                            'icon' => '⚙️',
                            'color' => 'purple',
                            'skills' => [
                                ['name' => 'Laravel', 'level' => 'Expert', 'exp' => '4+ years'],
                                ['name' => 'PHP 8', 'level' => 'Expert', 'exp' => '5+ years'],
                                ['name' => 'MySQL', 'level' => 'Advanced', 'exp' => '4+ years'],
                                ['name' => 'PostgreSQL', 'level' => 'Intermediate', 'exp' => '1+ year'],
                                ['name' => 'REST API Design', 'level' => 'Advanced', 'exp' => '3+ years'],
                                ['name' => 'Database Design', 'level' => 'Advanced', 'exp' => '4+ years'],
                            ],
                        ],
                        [
                            'title' => 'Tools & DevOps',
                            'icon' => '🔧',
                            'color' => 'pink',
                            'skills' => [
                                ['name' => 'Git & GitHub', 'level' => 'Advanced', 'exp' => '5+ years'],
                                ['name' => 'Docker', 'level' => 'Intermediate', 'exp' => '2+ years'],
                                ['name' => 'Linux/Ubuntu', 'level' => 'Intermediate', 'exp' => '3+ years'],
                                ['name' => 'AWS', 'level' => 'Intermediate', 'exp' => '1+ year'],
                                ['name' => 'CI/CD Pipelines', 'level' => 'Intermediate', 'exp' => '2+ years'],
                                ['name' => 'Vite & Webpack', 'level' => 'Advanced', 'exp' => '2+ years'],
                            ],
                        ],
                        [
                            'title' => 'Design & UX',
                            'icon' => '✨',
                            'color' => 'cyan',
                            'skills' => [
                                ['name' => 'UI/UX Design', 'level' => 'Advanced', 'exp' => '3+ years'],
                                ['name' => 'Figma', 'level' => 'Advanced', 'exp' => '2+ years'],
                                ['name' => 'Responsive Design', 'level' => 'Expert', 'exp' => '5+ years'],
                                ['name' => 'Web Animations', 'level' => 'Advanced', 'exp' => '3+ years'],
                                ['name' => 'Accessibility (A11y)', 'level' => 'Intermediate', 'exp' => '2+ years'],
                                ['name' => 'Color Theory', 'level' => 'Intermediate', 'exp' => '2+ years'],
                            ],
                        ],
                    ];
                @endphp

                @foreach ($skillCategories as $index => $category)
                    <div class="mb-24">
                        <!-- Category Header -->
                        <div class="mb-12">
                            <div class="flex items-center gap-4 mb-4">
                                <span class="text-5xl">{{ $category['icon'] }}</span>
                                <div>
                                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 dark:text-white">
                                        {{ $category['title'] }}
                                    </h2>
                                </div>
                            </div>
                            <div class="h-1 w-24 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full"></div>
                        </div>

                        <!-- Skills Grid -->
                        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($category['skills'] as $skill)
                                <div
                                    class="group relative p-6 rounded-2xl border border-gray-200/50 dark:border-slate-800/50 bg-white dark:bg-slate-900/50 overflow-hidden hover:border-blue-500/50 dark:hover:border-blue-500/50 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                                    <!-- Background Gradient -->
                                    <div
                                        class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-blue-500/10 to-purple-500/10 transition-opacity duration-500">
                                    </div>

                                    <!-- Content -->
                                    <div class="relative z-10">
                                        <div class="flex items-start justify-between mb-4">
                                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $skill['name'] }}
                                            </h3>
                                            <span
                                                class="px-3 py-1 text-xs font-bold rounded-full bg-gradient-to-r from-blue-500/10 to-purple-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20">
                                                {{ $skill['level'] }}
                                            </span>
                                        </div>

                                        <!-- Experience Badge -->
                                        <span
                                            class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-gray-300 mb-4">
                                            {{ $skill['exp'] }}
                                        </span>

                                        <!-- Proficiency Bar -->
                                        <div class="h-2 bg-gray-200 dark:bg-slate-700 rounded-full overflow-hidden">
                                            <div class="h-full bg-gradient-to-r from-blue-600 to-purple-600 group-hover:from-purple-600 group-hover:to-pink-600 transition-all duration-500"
                                                style="width: @if ($skill['level'] === 'Expert') 100% @elseif ($skill['level'] === 'Advanced') 85% @else 60% @endif;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Additional Skills -->
        <section class="relative py-24 px-6 bg-gradient-to-b from-gray-50 to-white dark:from-slate-900 dark:to-slate-950">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-black mb-6 text-gray-900 dark:text-white">
                        Additional Competencies
                    </h2>
                    <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                        Beyond the main areas, I'm also familiar with these technologies and concepts.
                    </p>
                </div>

                @php
                    $additionalSkills = [
                        'Testing Frameworks' => ['PHPUnit', 'Pest', 'Jest', 'Vitest'],
                        'Languages' => ['PHP', 'JavaScript', 'Python (Basic)', 'SQL'],
                        'Concepts' => ['OOP', 'Design Patterns', 'SOLID Principles', 'Clean Code'],
                        'Soft Skills' => [
                            'Problem Solving',
                            'Communication',
                            'Team Collaboration',
                            'Project Management',
                        ],
                    ];
                @endphp

                <div class="grid md:grid-cols-2 gap-8">
                    @foreach ($additionalSkills as $category => $items)
                        <div
                            class="p-8 rounded-2xl border border-gray-200/50 dark:border-slate-800/50 bg-white dark:bg-slate-900/50 hover:border-blue-500/50 dark:hover:border-blue-500/50 hover:shadow-xl transition-all duration-300">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">{{ $category }}</h3>
                            <div class="grid grid-cols-2 gap-4">
                                @foreach ($items as $item)
                                    <div
                                        class="px-4 py-3 rounded-lg bg-gradient-to-r from-blue-50 to-purple-50 dark:from-blue-950/20 dark:to-purple-950/20 border border-blue-200/50 dark:border-blue-800/50">
                                        <p class="font-semibold text-gray-900 dark:text-white">{{ $item }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Skills Summary Stats -->
        <section
            class="relative py-24 px-6 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 dark:from-blue-900 dark:via-purple-900 dark:to-pink-900">
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute top-1/2 left-1/4 w-64 h-64 bg-white/10 rounded-full blur-3xl animate-float"></div>
                <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-white/5 rounded-full blur-3xl animate-float"
                    style="animation-delay: 1s;"></div>
            </div>

            <div class="relative z-10 max-w-4xl mx-auto">
                <div class="grid md:grid-cols-3 gap-8 text-center text-white">
                    <div>
                        <div class="text-5xl font-black mb-2">5+</div>
                        <p class="text-lg opacity-90">Years of Experience</p>
                    </div>
                    <div>
                        <div class="text-5xl font-black mb-2">20+</div>
                        <p class="text-lg opacity-90">Technologies Mastered</p>
                    </div>
                    <div>
                        <div class="text-5xl font-black mb-2">100%</div>
                        <p class="text-lg opacity-90">Commitment to Quality</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="relative py-24 px-6 overflow-hidden">
            <!-- Gradient Background -->
            <div class="absolute inset-0 bg-gradient-to-b from-white to-gray-50 dark:from-slate-950 dark:to-slate-900">
            </div>

            <div class="relative z-10 max-w-3xl mx-auto text-center">
                <h2 class="text-5xl md:text-6xl font-black text-gray-900 dark:text-white mb-6">
                    Ready to Collaborate?
                </h2>
                <p class="text-xl text-gray-600 dark:text-gray-400 mb-10">
                    Let's discuss how my skills can help bring your next project to life.
                </p>
                <a href="{{ route('contact') }}"
                    class="group inline-flex items-center gap-3 px-10 py-5 font-bold text-lg rounded-xl text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:shadow-2xl hover:shadow-blue-500/50 hover:scale-110 transition-all duration-300">
                    Get In Touch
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
