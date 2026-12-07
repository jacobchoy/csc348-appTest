<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function show(User $user): View
    {
        $user->load([
            'profile',
            'posts' => fn ($query) => $query->latest(),
            'comments' => fn ($query) => $query->latest(),
            'comments.commentable',
            'savedPosts.user',
        ]);

        return view('users.show', compact('user'));
    }
}
