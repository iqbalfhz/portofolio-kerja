<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogTag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogTagController extends Controller
{
    public function index(): View
    {
        return view('admin.blog.tags.index', [
            'tags' => BlogTag::query()->latest()->paginate(25),
        ]);
    }

    public function create(): View
    {
        return view('admin.blog.tags.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
        ]);

        $data['slug'] = $this->generateUniqueSlug($data['name']);

        BlogTag::query()->create($data);

        return redirect()->route('admin.blog-tags.index')->with('success', 'Tag berhasil dibuat.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BlogTag $blogTag): View
    {
        return view('admin.blog.tags.edit', [
            'tag' => $blogTag,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BlogTag $blogTag): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
        ]);

        if ($blogTag->name !== $data['name']) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $blogTag->id);
        }

        $blogTag->update($data);

        return redirect()->route('admin.blog-tags.edit', $blogTag)->with('success', 'Tag berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BlogTag $blogTag): RedirectResponse
    {
        $blogTag->delete();

        return redirect()->route('admin.blog-tags.index')->with('success', 'Tag berhasil dihapus.');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            BlogTag::query()
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
