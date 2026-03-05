<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\BlogTag;
use Illuminate\Contracts\View\View;

class AnalyticsController extends Controller
{
    public function index(): View
    {
        $totalPosts = BlogPost::count();
        $publishedPosts = BlogPost::published()->count();
        $draftPosts = BlogPost::where('is_published', false)->count();
        $totalComments = BlogComment::count();
        $totalCategories = BlogCategory::count();
        $totalTags = BlogTag::count();

        // Top performing posts by comments
        $topPostsByComments = BlogPost::published()
            ->withCount('comments')
            ->orderByDesc('comments_count')
            ->limit(5)
            ->get();

        // Recent posts
        $recentPosts = BlogPost::latest('published_at')
            ->withCount('comments')
            ->limit(10)
            ->get();

        // Category distribution
        $categoryDistribution = BlogCategory::withCount('posts')
            ->orderByDesc('posts_count')
            ->limit(8)
            ->get();

        return view('admin.analytics.index', [
            'totalPosts' => $totalPosts,
            'publishedPosts' => $publishedPosts,
            'draftPosts' => $draftPosts,
            'totalComments' => $totalComments,
            'totalCategories' => $totalCategories,
            'totalTags' => $totalTags,
            'topPostsByComments' => $topPostsByComments,
            'recentPosts' => $recentPosts,
            'categoryDistribution' => $categoryDistribution,
        ]);
    }
}
