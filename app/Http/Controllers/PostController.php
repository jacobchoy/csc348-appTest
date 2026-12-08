<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::query()
            ->with(['user', 'comments.user'])
            ->withCount('savedByUsers')
            ->latest()
            ->paginate(5);

        // ids of posts the logged in user has saved, so the button can say Save or Unsave
        $savedIds = $request->user()->savedPosts()->pluck('posts.id');

        return view('welcome', compact('posts', 'savedIds'));
    }

    public function create(): View
    {
        return view('posts.create');
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['content', 'category']);

        if ($request->hasFile('image')) {
            // saves to storage/app/public/posts and gives back the path
            $data['image_path'] = $request->file('image')->store('posts', 'public');
        }

        $request->user()->posts()->create($data);

        return redirect()->route('home')->with('status', 'Post created.');
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);

        return view('posts.edit', compact('post'));
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        Gate::authorize('update', $post);

        $data = $request->safe()->only(['content', 'category']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($data);

        return redirect()->route('home')->with('status', 'Post updated.');
    }
}
