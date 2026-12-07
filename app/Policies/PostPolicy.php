<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function update(User $user, Post $post): bool
    {
        // attendants can edit any post
        return $user->id === $post->user_id || $user->role === 'attendant';
    }
}
