<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SavedPostController extends Controller
{
    public function toggle(Request $request, Post $post): RedirectResponse
    {
        // adds the row in post_user if it's not there, removes it if it is
        $request->user()->savedPosts()->toggle($post->id);

        return back();
    }
}
