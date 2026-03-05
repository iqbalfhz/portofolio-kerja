@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black">Categories</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola kategori untuk struktur konten blog.</p>
        </div>
        <a href="{{ route('admin.blog-categories.create') }}"
            class="rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 px-4 py-2 text-sm font-semibold text-white hover:from-blue-500 hover:to-purple-500 transition-all duration-300">+
            New Category</a>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-t border-slate-100 hover:bg-slate-50/70 transition-colors duration-200">
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $category->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $category->slug }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.blog-categories.edit', $category) }}"
                                class="text-blue-600 font-medium">Edit</a>
                            <form action="{{ route('admin.blog-categories.destroy', $category) }}" method="POST"
                                class="ml-3 inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 font-medium"
                                    onclick="return confirm('Hapus kategori ini?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-slate-500">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 flex justify-center">{{ $categories->links() }}</div>
@endsection
