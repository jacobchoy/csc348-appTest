<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function show(Request $request, User $user): View
    {
        $user->load([
            'profile',
            'posts' => fn ($query) => $query->latest(),
            'comments' => fn ($query) => $query->latest(),
            'comments.commentable',
        ]);

        // saved posts are private, so only load them on your own profile
        $isOwnProfile = $request->user()->is($user);

        if ($isOwnProfile) {
            $user->load('savedPosts.user');
        }

        return view('users.show', compact('user', 'isOwnProfile'));
    }
}
