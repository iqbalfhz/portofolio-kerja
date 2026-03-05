<?php

namespace App\Notifications;

use App\Models\BlogComment;
use App\Models\BlogPost;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminNewBlogCommentNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly BlogPost $post,
        private readonly BlogComment $comment,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Komentar Baru pada Artikel Blog')
            ->greeting('Halo Admin,')
            ->line('Ada komentar baru pada artikel: '.$this->post->title)
            ->line('Nama: '.$this->comment->name)
            ->line('Email: '.$this->comment->email)
            ->line('Komentar:')
            ->line($this->comment->content)
            ->action('Lihat Artikel', route('blog.show', $this->post->slug))
            ->line('Silakan cek dashboard admin untuk tindak lanjut jika diperlukan.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'blog_post_id' => $this->post->id,
            'blog_comment_id' => $this->comment->id,
        ];
    }
}
