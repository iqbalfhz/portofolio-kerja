@extends('layouts.site')

@section('content')
    <div class="mx-auto max-w-7xl px-6 py-10">
        <div class="mb-8">
            <h1
                class="text-4xl md:text-5xl font-black bg-clip-text text-transparent bg-gradient-to-r from-gray-900 to-blue-600 dark:from-white dark:to-blue-400">
                Blog & Insights
            </h1>
            <p class="mt-3 text-sm md:text-base text-gray-600 dark:text-gray-400">
                Artikel, insight, dan pengalaman kerja saya.
            </p>
        </div>

        <form method="GET" action="{{ route('blog.index') }}"
            class="mb-10 rounded-2xl border border-gray-200/70 dark:border-slate-800/70 bg-white/90 dark:bg-slate-900/80 p-5 shadow-sm">

            <!-- Search and Filters Grid -->
            <div class="grid gap-3 md:grid-cols-5 mb-4">
                <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari artikel, konten..."
                    class="md:col-span-2 rounded-lg border border-gray-300 dark:border-slate-700 dark:bg-slate-900/70 dark:text-gray-100 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
                <select name="category"
                    class="rounded-lg border border-gray-300 dark:border-slate-700 dark:bg-slate-900/70 dark:text-gray-100 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <select name="tag"
                    class="rounded-lg border border-gray-300 dark:border-slate-700 dark:bg-slate-900/70 dark:text-gray-100 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
                    <option value="">Semua tag</option>
                    @foreach ($tags as $tag)
                        <option value="{{ $tag->slug }}" @selected($filters['tag'] === $tag->slug)>{{ $tag->name }}</option>
                    @endforeach
                </select>
                <button type="submit"
                    class="rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 px-4 py-2 text-sm font-semibold text-white hover:from-blue-500 hover:to-purple-500 transition-all duration-300">
                    Cari
                </button>
            </div>

            <!-- Sort and Clear Filters -->
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <label for="sort" class="text-sm font-medium text-gray-600 dark:text-gray-400">Urutkan:</label>
                    <select name="sort" id="sort" onchange="this.form.submit()"
                        class="rounded-lg border border-gray-300 dark:border-slate-700 dark:bg-slate-900/70 dark:text-gray-100 px-3 py-1.5 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
                        <option value="newest" @selected($filters['sort'] === 'newest')>Terbaru</option>
                        <option value="oldest" @selected($filters['sort'] === 'oldest')>Terlama</option>
                        <option value="title" @selected($filters['sort'] === 'title')>A-Z</option>
                    </select>
                </div>

                @if ($filters['search'] || $filters['category'] || $filters['tag'])
                    <a href="{{ route('blog.index') }}"
                        class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-red-600 dark:hover:text-red-400 transition flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Hapus filter
                    </a>
                @endif
            </div>

            <!-- Active Filters Chips -->
            @if ($filters['search'] || $filters['category'] || $filters['tag'])
                <div class="mt-4 flex flex-wrap gap-2">
                    @if ($filters['search'])
                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-blue-100 dark:bg-blue-900/30 px-3 py-1 text-xs font-medium text-blue-700 dark:text-blue-400">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd" />
                            </svg>
                            {{ $filters['search'] }}
                        </span>
                    @endif
                    @if ($filters['category'])
                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-purple-100 dark:bg-purple-900/30 px-3 py-1 text-xs font-medium text-purple-700 dark:text-purple-400">
                            📁 {{ $categories->where('slug', $filters['category'])->first()?->name }}
                        </span>
                    @endif
                    @if ($filters['tag'])
                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-green-100 dark:bg-green-900/30 px-3 py-1 text-xs font-medium text-green-700 dark:text-green-400">
                            🏷️ {{ $tags->where('slug', $filters['tag'])->first()?->name }}
                        </span>
                    @endif
                </div>
            @endif
        </form>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <article
                    class="group overflow-hidden rounded-2xl border border-gray-200/70 dark:border-slate-800/70 bg-white dark:bg-slate-900 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    @if ($post->cover_image)
                        <img src="{{ asset('storage/' . $post->cover_image) }}" alt="{{ $post->title }}"
                            class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @endif
                    <div class="p-5">
                        <div class="mb-3 text-xs text-gray-500 dark:text-gray-400">
                            {{ optional($post->published_at)->format('d M Y') }}
                            @if ($post->category)
                                • {{ $post->category->name }}
                            @endif
                        </div>
                        <h2 class="line-clamp-2 text-lg font-bold text-gray-900 dark:text-white">{{ $post->title }}</h2>
                        <p class="mt-3 line-clamp-3 text-sm text-gray-600 dark:text-gray-400">{{ $post->excerpt }}</p>
                        <a href="{{ route('blog.show', $post->slug) }}"
                            class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-blue-600 dark:text-blue-400 group-hover:gap-3 transition-all duration-300">
                            Baca selengkapnya
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </article>
            @empty
                <div
                    class="col-span-full rounded-2xl border border-dashed border-gray-300 dark:border-slate-700 p-10 text-center">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Belum ada artikel.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-10 flex justify-center">
            {{ $posts->links() }}
        </div>
    </div>
@endsection
