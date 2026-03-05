@extends('layouts.site')

@section('content')
    <article class="mx-auto max-w-4xl px-6 py-10">
        <a href="{{ route('blog.index') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 dark:text-blue-400">
            <span>←</span>
            <span>Kembali ke blog</span>
        </a>
        <h1 class="mt-4 text-4xl md:text-5xl font-black leading-tight text-gray-900 dark:text-white">{{ $post->title }}</h1>

        <div class="mt-4 text-sm text-gray-500 dark:text-gray-400">
            {{ optional($post->published_at)->format('d M Y') }}
            @if ($post->category)
                • {{ $post->category->name }}
            @endif
        </div>

        @if ($post->cover_image)
            <img src="{{ asset('storage/' . $post->cover_image) }}" alt="{{ $post->title }}"
                class="mt-7 h-80 w-full rounded-2xl object-cover shadow-lg">
        @endif

        <div
            class="prose prose-slate dark:prose-invert mt-10 max-w-none prose-headings:font-bold prose-a:text-blue-600 prose-a:no-underline hover:prose-a:underline">
            {!! $post->content !!}
        </div>

        <div class="mt-10 flex flex-wrap gap-2">
            @foreach ($post->tags as $tag)
                <span
                    class="rounded-full border border-blue-500/20 bg-gradient-to-r from-blue-500/10 to-purple-500/10 px-3 py-1 text-xs font-semibold text-blue-700 dark:text-blue-300">#{{ $tag->name }}</span>
            @endforeach
        </div>

        @php
            $shareUrl = urlencode(route('blog.show', $post->slug));
            $shareText = urlencode($post->title);
        @endphp
        <div class="mt-10 rounded-2xl border border-gray-200/70 dark:border-slate-800/70 bg-white dark:bg-slate-900 p-5">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Bagikan artikel</h3>
            <div class="mt-3 flex flex-wrap gap-3 text-sm">
                <a class="text-blue-600 dark:text-blue-400 font-medium"
                    href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank"
                    rel="noreferrer">LinkedIn</a>
                <a class="text-blue-600 dark:text-blue-400 font-medium"
                    href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}" target="_blank"
                    rel="noreferrer">X / Twitter</a>
                <a class="text-blue-600 dark:text-blue-400 font-medium"
                    href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank"
                    rel="noreferrer">WhatsApp</a>
                <a class="text-blue-600 dark:text-blue-400 font-medium"
                    href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank"
                    rel="noreferrer">Facebook</a>
            </div>
        </div>

        @if ($authorProfile)
            <section
                class="mt-10 rounded-2xl border border-gray-200/70 dark:border-slate-800/70 bg-white dark:bg-slate-900 p-6">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white">Tentang Penulis</h3>
                <div class="mt-4 flex items-start gap-4">
                    @if ($authorProfile->photo_path)
                        <img src="{{ asset('storage/' . $authorProfile->photo_path) }}"
                            alt="{{ $authorProfile->full_name }}" class="h-16 w-16 rounded-full object-cover">
                    @endif
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-white">{{ $authorProfile->full_name }}</p>
                        @if ($authorProfile->headline)
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $authorProfile->headline }}</p>
                        @endif
                        <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">{{ $authorProfile->bio }}</p>
                    </div>
                </div>
            </section>
        @endif

        <section class="mt-10">
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Komentar ({{ $post->comments->count() }})</h3>
            <form action="{{ route('blog.comments.store', $post->slug) }}" method="POST"
                class="mt-4 space-y-3 rounded-2xl border border-gray-200/70 dark:border-slate-800/70 bg-white dark:bg-slate-900 p-5">
                @csrf
                <input type="text" name="name" placeholder="Nama"
                    class="w-full rounded-lg border-gray-300 dark:border-slate-700 dark:bg-slate-900/70 dark:text-gray-100 text-sm focus:border-blue-500 focus:ring-blue-500"
                    required>
                <input type="email" name="email" placeholder="Email"
                    class="w-full rounded-lg border-gray-300 dark:border-slate-700 dark:bg-slate-900/70 dark:text-gray-100 text-sm focus:border-blue-500 focus:ring-blue-500"
                    required>
                <textarea name="content" rows="4" placeholder="Tulis komentar..."
                    class="w-full rounded-lg border-gray-300 dark:border-slate-700 dark:bg-slate-900/70 dark:text-gray-100 text-sm focus:border-blue-500 focus:ring-blue-500"
                    required></textarea>
                <button
                    class="rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 px-4 py-2 text-sm font-semibold text-white hover:from-blue-500 hover:to-purple-500 transition-all duration-300">Kirim
                    Komentar</button>
            </form>

            <div class="mt-6 space-y-4">
                @forelse ($post->comments as $comment)
                    <div
                        class="rounded-2xl border border-gray-200/70 dark:border-slate-800/70 bg-white dark:bg-slate-900 p-4">
                        <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $comment->name }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $comment->created_at->format('d M Y H:i') }}</div>
                        <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">{{ $comment->content }}</p>
                    </div>
                @empty
                    <p class="text-sm text-gray-600 dark:text-gray-400">Belum ada komentar.</p>
                @endforelse
            </div>
        </section>

        @if ($relatedPosts->isNotEmpty())
            <section class="mt-12">
                <div class="mb-6">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Artikel Terkait</h2>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Lanjutkan membaca artikel yang relevan</p>
                </div>
                <div class="grid gap-6 md:grid-cols-3">
                    @foreach ($relatedPosts as $related)
                        <a href="{{ route('blog.show', $related->slug) }}"
                            class="group overflow-hidden rounded-2xl border border-gray-200/70 dark:border-slate-800/70 bg-white dark:bg-slate-900 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                            @if ($related->cover_image)
                                <div class="overflow-hidden h-40">
                                    <img src="{{ asset('storage/' . $related->cover_image) }}" alt="{{ $related->title }}"
                                        class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </div>
                            @else
                                <div
                                    class="h-40 w-full bg-gradient-to-br from-blue-500/10 to-purple-500/10 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                            <div class="p-4">
                                <div class="text-xs text-gray-500 dark:text-gray-400 flex items-center gap-2">
                                    <time>{{ optional($related->published_at)->format('d M Y') }}</time>
                                    @if ($related->category)
                                        <span
                                            class="text-blue-600 dark:text-blue-400 font-medium">{{ $related->category->name }}</span>
                                    @endif
                                </div>
                                <h3
                                    class="mt-2 line-clamp-2 text-sm font-semibold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                    {{ $related->title }}</h3>
                                <p class="mt-2 line-clamp-2 text-xs text-gray-600 dark:text-gray-400">
                                    {{ $related->excerpt }}</p>
                                @if ($related->tags->isNotEmpty())
                                    <div class="mt-3 flex flex-wrap gap-1">
                                        @foreach ($related->tags->take(2) as $tag)
                                            <span
                                                class="text-xs font-medium text-blue-600 dark:text-blue-400">#{{ $tag->name }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
