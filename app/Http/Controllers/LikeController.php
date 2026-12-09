<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Request $request, Post $post): RedirectResponse
    {
        // same idea as saving, likes if you haven't, unlikes if you have
        $request->user()->likedPosts()->toggle($post->id);

        return back();
    }
}
