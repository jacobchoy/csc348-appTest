@extends('layouts.app')

@section('content')
    <h1>Plane App feed</h1>

    <article class="flight-info" aria-labelledby="flight-heading">
        <h2 id="flight-heading">Your flight {{ auth()->user()->flight_number }}</h2>

        @if ($flight)
            <p>{{ $flight['from'] }} &rarr; {{ $flight['to'] }}</p>
            <div class="grid">
                <div><small class="muted">Altitude</small><br><strong>{{ $flight['altitude'] !== null ? number_format($flight['altitude']).' m' : 'Not available' }}</strong></div>
                <div><small class="muted">Speed</small><br><strong>{{ $flight['speed'] !== null ? number_format($flight['speed']).' km/h' : 'Not available' }}</strong></div>
                <div><small class="muted">Estimated arrival</small><br><strong>{{ $flight['eta'] ?? 'Not available' }}</strong></div>
            </div>
        @else
            <p class="muted">Live flight data is not available right now.</p>
        @endif
    </article>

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
