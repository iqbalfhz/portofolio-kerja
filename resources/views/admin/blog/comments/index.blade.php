@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <div class="mb-2 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Comments</h1>
                <p class="text-sm text-gray-600 dark:text-gray-400">Review and moderate blog post comments</p>
            </div>
        </div>
    </div>

    @if (session('status'))
        <div
            class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700 dark:border-green-900/30 dark:bg-green-900/20 dark:text-green-400">
            {{ session('status') }}
        </div>
    @endif

    @if ($comments->count() > 0)
        <div
            class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50">
                            <th class="px-6 py-4 text-left font-semibold text-gray-900 dark:text-white">Name</th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-900 dark:text-white">Email</th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-900 dark:text-white">Post</th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-900 dark:text-white">Comment</th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-900 dark:text-white">Date</th>
                            <th class="px-6 py-4 text-center font-semibold text-gray-900 dark:text-white">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($comments as $comment)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $comment->name }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-gray-600 dark:text-gray-400 text-xs break-all">{{ $comment->email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.blog-posts.edit', $comment->post) }}"
                                        class="font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">
                                        {{ Str::limit($comment->post->title, 30) }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-gray-600 dark:text-gray-400 text-xs max-w-xs truncate">
                                        {{ $comment->content }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-gray-500 dark:text-gray-400 text-xs">
                                        {{ $comment->created_at->format('M d, Y') }}</p>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <form action="{{ route('admin.blog-comments.destroy', $comment) }}" method="POST"
                                        class="inline" onsubmit="return confirm('Delete this comment?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 font-medium text-sm">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    <h3 class="mt-4 text-lg font-semibold text-gray-900 dark:text-white">No comments yet
                                    </h3>
                                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Comments will appear here once
                                        published on blog posts.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($comments->hasPages())
                <div class="border-t border-gray-200 dark:border-gray-700 px-6 py-4">
                    {{ $comments->links('vendor.pagination.tailwind') }}
                </div>
            @endif
        </div>
    @else
        <div
            class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-12 text-center dark:border-gray-600 dark:bg-gray-800/50">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
            <h3 class="mt-4 text-lg font-semibold text-gray-900 dark:text-white">No comments yet</h3>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Comments will appear here once published on blog posts.
            </p>
        </div>
    @endif
@endsection
