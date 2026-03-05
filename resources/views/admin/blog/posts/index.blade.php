@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black">Posts</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola artikel, status publikasi, dan jadwal tayang.</p>
        </div>
        <a href="{{ route('admin.blog-posts.create') }}"
            class="rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 px-4 py-2 text-sm font-semibold text-white hover:from-blue-500 hover:to-purple-500 transition-all duration-300">+
            Post</a>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Published</th>
                    <th class="px-4 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr class="border-t border-slate-100 hover:bg-slate-50/70 transition-colors duration-200">
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $post->title }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $post->category?->name ?? '-' }}</td>
                        <td class="px-4 py-3">
                            @if ($post->is_published)
                                <span
                                    class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">Published</span>
                            @else
                                <span
                                    class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Draft</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ optional($post->published_at)->format('d M Y H:i') ?? '-' }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.blog-posts.edit', $post) }}" class="text-blue-600 font-medium">Edit</a>
                            <form action="{{ route('admin.blog-posts.destroy', $post) }}" method="POST"
                                class="ml-3 inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 font-medium"
                                    onclick="return confirm('Hapus post ini?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada artikel.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 flex justify-center">{{ $posts->links() }}</div>
@endsection
