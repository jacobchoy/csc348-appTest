@extends('layouts.app')

@section('content')
    <h1>Plane App feed</h1>

    @if ($posts->isEmpty())
        <p>No posts have been created yet.</p>
    @else
        @foreach ($posts as $post)
            <article>
                <header class="post-header">
                    <div>
                        <strong><a href="{{ route('users.show', $post->user) }}">{{ $post->user->name }}</a></strong>
                        <br>
                        <small class="muted">
                            {{ $post->created_at->diffForHumans() }}
                            &middot; {{ str_replace('_', ' ', $post->category) }}
                            &middot; Saved by {{ $post->saved_by_users_count }}
                        </small>
                    </div>

                    <div class="post-actions">
                        @can('update', $post)
                            <a href="{{ route('posts.edit', $post) }}" role="button" class="secondary outline">Edit</a>
                        @endcan

                        <form method="POST" action="{{ route('posts.save', $post) }}">
                            @csrf
                            <button type="submit" class="outline">
                                {{ $savedIds->contains($post->id) ? 'Unsave' : 'Save' }}
                            </button>
                        </form>
                    </div>
                </header>

                <p>{{ $post->content }}</p>

                @if ($post->image_path)
                    <img class="post-image" src="{{ asset('storage/'.$post->image_path) }}" alt="Image posted by {{ $post->user->name }}">
                @endif

                <footer>
                    @include('comments.section', [
                        'comments' => $post->comments,
                        'action' => route('posts.comments.store', $post),
                        'formId' => 'comment-post-'.$post->id,
                    ])
                </footer>
            </article>
        @endforeach

        {{ $posts->links('partials.pagination') }}
    @endif
@endsection
