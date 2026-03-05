@extends('layouts.admin')

@section('content')
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col gap-2">
            <h2 class="text-xl font-semibold text-slate-700">Blog Performance</h2>
            <p class="text-sm text-slate-500">Monitor your blog's growth and engagement</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-6 mb-8">
        <!-- Total Posts -->
        <div
            class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 p-6 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
            <div
                class="absolute inset-0 bg-gradient-to-br from-blue-400/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            </div>
            <div class="relative flex items-start justify-between">
                <div class="flex-1">
                    <p class="text-xs font-semibold text-blue-600 uppercase tracking-wide">Total Posts</p>
                    <p class="mt-3 text-3xl font-bold text-blue-900">{{ $totalPosts }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-600/10">
                    <svg class="h-6 w-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M5.5 13a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.3A4.5 4.5 0 1113.5 13H11V9.413l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13H5.5z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Published Posts -->
        <div
            class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100 border border-emerald-200 p-6 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
            <div
                class="absolute inset-0 bg-gradient-to-br from-emerald-400/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            </div>
            <div class="relative flex items-start justify-between">
                <div class="flex-1">
                    <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wide">Published</p>
                    <p class="mt-3 text-3xl font-bold text-emerald-900">{{ $publishedPosts }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-600/10">
                    <svg class="h-6 w-6 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Draft Posts -->
        <div
            class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-amber-50 to-amber-100 border border-amber-200 p-6 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
            <div
                class="absolute inset-0 bg-gradient-to-br from-amber-400/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            </div>
            <div class="relative flex items-start justify-between">
                <div class="flex-1">
                    <p class="text-xs font-semibold text-amber-600 uppercase tracking-wide">Drafts</p>
                    <p class="mt-3 text-3xl font-bold text-amber-900">{{ $draftPosts }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-600/10">
                    <svg class="h-6 w-6 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Comments -->
        <div
            class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-violet-50 to-violet-100 border border-violet-200 p-6 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
            <div
                class="absolute inset-0 bg-gradient-to-br from-violet-400/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            </div>
            <div class="relative flex items-start justify-between">
                <div class="flex-1">
                    <p class="text-xs font-semibold text-violet-600 uppercase tracking-wide">Comments</p>
                    <p class="mt-3 text-3xl font-bold text-violet-900">{{ $totalComments }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-600/10">
                    <svg class="h-6 w-6 text-violet-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 5a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Categories -->
        <div
            class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-rose-50 to-rose-100 border border-rose-200 p-6 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
            <div
                class="absolute inset-0 bg-gradient-to-br from-rose-400/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            </div>
            <div class="relative flex items-start justify-between">
                <div class="flex-1">
                    <p class="text-xs font-semibold text-rose-600 uppercase tracking-wide">Categories</p>
                    <p class="mt-3 text-3xl font-bold text-rose-900">{{ $totalCategories }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-600/10">
                    <svg class="h-6 w-6 text-rose-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 6a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM2 6h16v2H2V6z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Tags -->
        <div
            class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-cyan-50 to-cyan-100 border border-cyan-200 p-6 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
            <div
                class="absolute inset-0 bg-gradient-to-br from-cyan-400/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            </div>
            <div class="relative flex items-start justify-between">
                <div class="flex-1">
                    <p class="text-xs font-semibold text-cyan-600 uppercase tracking-wide">Tags</p>
                    <p class="mt-3 text-3xl font-bold text-cyan-900">{{ $totalTags }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-600/10">
                    <svg class="h-6 w-6 text-cyan-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M17.778 8.222c-4.296-4.296-11.26-4.296-15.556 0A11.001 11.001 0 003 13.956a11.001 11.001 0 0015.778-5.734zM9.5 7a2.5 2.5 0 100 5 2.5 2.5 0 000-5z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Lists Row -->
    <div class="grid gap-6 lg:grid-cols-3 mb-8">
        <!-- Top Posts by Comments -->
        <div class="lg:col-span-2 rounded-xl border border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Top Posts by Comments</h2>
            <div class="space-y-3">
                @forelse ($topPostsByComments as $post)
                    <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50 dark:bg-slate-800/50">
                        <div class="flex items-start gap-3 flex-1">
                            <div class="flex-shrink-0 w-2 h-2 bg-blue-600 rounded-full mt-2"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                    {{ $post->title }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ optional($post->published_at)->format('d M Y') }}</p>
                            </div>
                        </div>
                        <span
                            class="ml-2 inline-flex items-center gap-1 rounded-full bg-blue-100 dark:bg-blue-900/30 px-2 py-1 text-xs font-medium text-blue-700 dark:text-blue-400">
                            💬 {{ $post->comments_count }}
                        </span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">No posts yet</p>
                @endforelse
            </div>
        </div>

        <!-- Category Distribution -->
        <div class="rounded-xl border border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Categories</h2>
            <div class="space-y-3">
                @forelse ($categoryDistribution as $category)
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $category->name }}</p>
                            <div class="mt-1 h-2 w-full rounded-full bg-gray-200 dark:bg-slate-700 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-blue-600 to-purple-600"
                                    style="width: {{ ($category->posts_count / ($categoryDistribution->sum('posts_count') ?: 1)) * 100 }}%">
                                </div>
                            </div>
                        </div>
                        <span
                            class="ml-2 text-sm font-semibold text-gray-900 dark:text-white">{{ $category->posts_count }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">No categories</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Posts -->
    <div class="rounded-xl border border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Recent Posts</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-300">Title</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-300">Category</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-300">Status</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-300">Published</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-300">Comments</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-slate-700">
                    @forelse ($recentPosts as $post)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/50 transition">
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.blog-posts.edit', $post) }}"
                                    class="font-medium text-blue-600 dark:text-blue-400 hover:underline">
                                    {{ Str::limit($post->title, 40) }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">
                                {{ $post->category?->name ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($post->is_published)
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-green-100 dark:bg-green-900/30 px-2 py-1 text-xs font-medium text-green-700 dark:text-green-400">
                                        ✓ Published
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-yellow-100 dark:bg-yellow-900/30 px-2 py-1 text-xs font-medium text-yellow-700 dark:text-yellow-400">
                                        ✎ Draft
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">
                                {{ optional($post->published_at)->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center gap-1 rounded-full bg-blue-100 dark:bg-blue-900/30 px-2 py-1 text-xs font-medium text-blue-700 dark:text-blue-400">
                                    💬 {{ $post->comments_count ?? 0 }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                No posts found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    </div>
@endsection
