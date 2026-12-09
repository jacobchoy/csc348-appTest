<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewComment extends Notification
{
    public function __construct(public Comment $comment)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    // this array gets saved as json in the notifications table
    public function toArray(object $notifiable): array
    {
        return [
            'post_id' => $this->comment->commentable_id,
            'commenter_id' => $this->comment->user->id,
            'commenter_name' => $this->comment->user->name,
            'post_preview' => Str::limit($this->comment->commentable->content, 40),
            'comment' => Str::limit($this->comment->body, 80),
        ];
    }
}
