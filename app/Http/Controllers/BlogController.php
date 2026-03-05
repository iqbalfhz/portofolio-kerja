<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\Profile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $query = BlogPost::query()
            ->published()
            ->with(['category', 'tags']);

        if ($request->filled('search')) {
            $search = trim((string) $request->string('search'));

            $query->where(function ($builder) use ($search): void {
                $builder
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($builder) use ($request): void {
                $builder->where('slug', $request->string('category'));
            });
        }

        if ($request->filled('tag')) {
            $query->whereHas('tags', function ($builder) use ($request): void {
                $builder->where('slug', $request->string('tag'));
            });
        }

        // Sorting
        $sort = $request->string('sort', 'newest');
        match ($sort) {
            'oldest' => $query->oldest('published_at'),
            'title' => $query->orderBy('title'),
            default => $query->latest('published_at'),
        };

        return view('blog.index', [
            'posts' => $query->paginate(9)->withQueryString(),
            'categories' => BlogCategory::query()->orderBy('name')->get(),
            'tags' => BlogTag::query()->orderBy('name')->get(),
            'filters' => [
                'search' => (string) $request->string('search'),
                'category' => (string) $request->string('category'),
                'tag' => (string) $request->string('tag'),
                'sort' => $sort,
            ],
        ]);
    }

    public function show(BlogPost $post): View
    {
        abort_unless(
            $post->is_published && $post->published_at && $post->published_at->lessThanOrEqualTo(now()),
            404,
        );

        $post->load([
            'category',
            'tags',
            'comments' => fn ($query) => $query->latest(),
            'author.profile',
        ]);

        $authorProfile = Profile::query()->first();

        $relatedPosts = BlogPost::query()
            ->published()
            ->whereKeyNot($post->id)
            ->where(function ($query) use ($post): void {
                if ($post->blog_category_id) {
                    $query->orWhere('blog_category_id', $post->blog_category_id);
                }

                $tagIds = $post->tags->pluck('id');

                if ($tagIds->isNotEmpty()) {
                    $query->orWhereHas('tags', fn ($builder) => $builder->whereIn('blog_tags.id', $tagIds));
                }
            })
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('blog.show', [
            'post' => $post,
            'authorProfile' => $post->author?->profile ?? $authorProfile,
            'relatedPosts' => $relatedPosts,
        ]);
    }
}
