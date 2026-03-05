<?php

namespace App\Http\Controllers\Admin;

use App\Models\BlogComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BlogCommentController extends \App\Http\Controllers\Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.blog.comments.index', [
            'comments' => BlogComment::with('post')
                ->latest()
                ->paginate(15),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BlogComment $comment): RedirectResponse
    {
        $comment->delete();

        return redirect()->route('admin.blog-comments.index')
            ->with('status', 'Comment deleted successfully!');
    }
}
