<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()
            ->with('user')
            ->latest()
            ->paginate(5);

        return view('welcome', compact('posts'));
    }
}
