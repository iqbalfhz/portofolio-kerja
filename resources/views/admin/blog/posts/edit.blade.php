@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <div class="mb-2 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Edit Post</h1>
                <p class="text-sm text-gray-600 dark:text-gray-400">Update your blog post details</p>
            </div>
            <a href="{{ route('admin.blog-posts.index') }}"
                class="text-sm font-medium text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200">←
                Back</a>
        </div>
    </div>

    <form action="{{ route('admin.blog-posts.update', $post) }}" method="POST" enctype="multipart/form-data"
        class="rounded-xl border border-gray-200 bg-white p-8 dark:border-gray-700 dark:bg-gray-900">
        @csrf
        @method('PUT')
        @include('admin.blog.posts._form')
        <div class="mt-8 flex gap-3">
            <button type="submit"
                class="inline-flex items-center rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-3 font-semibold text-white shadow-lg shadow-blue-500/30 transition-all duration-300 hover:from-blue-500 hover:to-purple-500">Update
                Post</button>
            <a href="{{ route('admin.blog-posts.index') }}"
                class="inline-flex items-center rounded-xl border border-gray-300 px-6 py-3 font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-800">Cancel</a>
        </div>
    </form>
@endsection
