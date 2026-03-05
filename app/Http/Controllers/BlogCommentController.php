<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\User;
use App\Notifications\AdminNewBlogCommentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class BlogCommentController extends Controller
{
    public function store(Request $request, BlogPost $post)
    {
        abort_unless($post->is_published, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'content' => ['required', 'string', 'max:2000'],
        ]);

        $comment = $post->comments()->create($data);

        $admins = User::query()->where('is_admin', true)->get();

        if ($admins->isNotEmpty()) {
            Notification::send($admins, new AdminNewBlogCommentNotification($post, $comment));
        }

        return back()->with('success', 'Komentar berhasil dikirim.');
    }
}
