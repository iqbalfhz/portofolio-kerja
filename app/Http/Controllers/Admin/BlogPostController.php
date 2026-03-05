<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function index(): View
    {
        return view('admin.blog.posts.index', [
            'posts' => BlogPost::query()->with('category')->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.blog.posts.create', [
            'categories' => BlogCategory::query()->orderBy('name')->get(),
            'tags' => BlogTag::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('blog/covers', 'public');
        }

        $data['slug'] = $this->generateUniqueSlug($data['title']);
        $data['content'] = $this->sanitizeContent($data['content']);
        $data['user_id'] = $request->user()?->id;
        $data['published_at'] = $data['is_published'] ? ($data['published_at'] ?? now()) : null;

        $post = BlogPost::query()->create($data);
        $post->tags()->sync($request->input('tags', []));

        return redirect()->route('admin.blog-posts.index')->with('success', 'Artikel berhasil dibuat.');
    }

    public function edit(BlogPost $blogPost): View
    {
        return view('admin.blog.posts.edit', [
            'post' => $blogPost->load('tags'),
            'categories' => BlogCategory::query()->orderBy('name')->get(),
            'tags' => BlogTag::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, BlogPost $blogPost): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('cover_image')) {
            if ($blogPost->cover_image) {
                Storage::disk('public')->delete($blogPost->cover_image);
            }

            $data['cover_image'] = $request->file('cover_image')->store('blog/covers', 'public');
        }

        if ($blogPost->title !== $data['title']) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $blogPost->id);
        }

        $data['content'] = $this->sanitizeContent($data['content']);
        $data['published_at'] = $data['is_published'] ? ($data['published_at'] ?? $blogPost->published_at ?? now()) : null;

        $blogPost->update($data);
        $blogPost->tags()->sync($request->input('tags', []));

        return redirect()->route('admin.blog-posts.edit', $blogPost)->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(BlogPost $blogPost): RedirectResponse
    {
        if ($blogPost->cover_image) {
            Storage::disk('public')->delete($blogPost->cover_image);
        }

        $blogPost->delete();

        return redirect()->route('admin.blog-posts.index')->with('success', 'Artikel berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'blog_category_id' => ['nullable', 'exists:blog_categories,id'],
            'title' => ['required', 'string', 'max:180'],
            'excerpt' => ['nullable', 'string', 'max:350'],
            'content' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:blog_tags,id'],
        ]);
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            BlogPost::query()
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function sanitizeContent(string $content): string
    {
        return strip_tags($content, '<p><br><strong><em><u><ol><ul><li><a><h1><h2><h3><h4><blockquote><code><pre><img>');
    }
}
