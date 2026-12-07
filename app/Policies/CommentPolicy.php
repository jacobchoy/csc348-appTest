<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    public function update(User $user, Comment $comment): bool
    {
        // same rule as posts, attendants can edit any comment
        return $user->id === $comment->user_id || $user->role === 'attendant';
    }
}
