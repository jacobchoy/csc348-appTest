@extends('layouts.app')

@section('content')
    <h1>{{ $user->name }} @include('partials.crew-badge', ['user' => $user])</h1>

    <article>
        <p>{{ $user->profile?->bio ?? 'This user has not written a bio yet.' }}</p>
        <footer>
            <small>
                {{ ucfirst($user->role) }} on flight {{ $user->flight_number ?? 'unknown' }},
                seat {{ $user->seat_number ?? 'unknown' }}
            </small>
        </footer>
    </article>

    <h2>Posts ({{ $user->posts->count() }})</h2>

    @forelse ($user->posts as $post)
        <article>
            <p>{{ $post->content }}</p>
            @if ($post->image_path)
                <img src="{{ asset('storage/'.$post->image_path) }}" alt="Image posted by {{ $user->name }}">
            @endif
            <footer>
                <small>
                    {{ str_replace('_', ' ', $post->category) }} &middot; {{ $post->created_at->diffForHumans() }}
                </small>
                <a href="{{ route('posts.show', $post) }}" role="button" class="outline view-post">View post</a>
            </footer>
        </article>
    @empty
        <p>No posts yet.</p>
    @endforelse

    <h2>Comments ({{ $user->comments->count() }})</h2>

    @forelse ($user->comments as $comment)
        <article>
            <p>{{ $comment->body }}</p>
            <footer>
                <small>
                    {{-- comments can be on a post or a lavatory --}}
                    @if ($comment->commentable instanceof \App\Models\Post)
                        On a post: <a href="{{ route('posts.show', $comment->commentable) }}">"{{ Str::limit($comment->commentable->content, 50) }}"</a>
                    @else
                        On lavatory <a href="{{ route('lavatories.index') }}">{{ $comment->commentable->location }}</a>
                    @endif
                    &middot; {{ $comment->created_at->diffForHumans() }}
                </small>
            </footer>
        </article>
    @empty
        <p>No comments yet.</p>
    @endforelse

    @if ($isOwnProfile)
        <h2>Saved posts ({{ $user->savedPosts->count() }})</h2>

        @forelse ($user->savedPosts as $post)
            <article>
                <p>{{ $post->content }}</p>
                <footer>
                    <small>
                        By <a href="{{ route('users.show', $post->user) }}">{{ $post->user->name }}</a>
                        &middot; saved {{ $post->pivot->created_at->diffForHumans() }}
                    </small>
                    <a href="{{ route('posts.show', $post) }}" role="button" class="outline view-post">View post</a>
                </footer>
            </article>
        @empty
            <p>No saved posts yet.</p>
        @endforelse
    @endif
@endsection
