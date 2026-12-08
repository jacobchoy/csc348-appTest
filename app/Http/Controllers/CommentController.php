<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Lavatory;
use App\Models\Post;
use App\Notifications\NewComment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function store(Request $request, Post $post): JsonResponse
    {
        $comment = $this->saveComment($request, $post);

        // let the post owner know, unless they commented on their own post
        if ($post->user_id !== $request->user()->id) {
            $post->user->notify(new NewComment($comment));
        }

        // send back the rendered comment so the JS can just drop it into the page
        return response()->json([
            'html' => view('comments.item', compact('comment'))->render(),
        ], 201);
    }

    public function storeOnLavatory(Request $request, Lavatory $lavatory): JsonResponse
    {
        $comment = $this->saveComment($request, $lavatory);

        return response()->json([
            'html' => view('comments.item', compact('comment'))->render(),
        ], 201);
    }

    // posts and lavatories both have a comments() relationship, so this works for either
    private function saveComment(Request $request, Post|Lavatory $commentable): Comment
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:500'],
        ]);

        return $commentable->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);
    }

    public function edit(Comment $comment): View
    {
        Gate::authorize('update', $comment);

        return view('comments.edit', compact('comment'));
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        Gate::authorize('update', $comment);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:500'],
        ]);

        $comment->update($validated);

        // go back to wherever the comment lives
        $route = $comment->commentable instanceof Lavatory ? 'lavatories.index' : 'home';

        return redirect()->route($route)->with('status', 'Comment updated.');
    }
}
