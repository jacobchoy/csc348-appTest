{{-- attendant posts get a coloured edge so they stand out --}}
<article @class(['crew-post' => $post->user->role === 'attendant'])>
    <header class="post-header">
        <div>
            <strong><a href="{{ route('users.show', $post->user) }}">{{ $post->user->name }}</a></strong>
            @include('partials.crew-badge', ['user' => $post->user])
            <br>
            <small class="muted">
                {{ $post->created_at->diffForHumans() }}
                &middot; {{ str_replace('_', ' ', $post->category) }}
                &middot; {{ $post->liked_by_users_count }} {{ Str::plural('like', $post->liked_by_users_count) }}
                &middot; Saved by {{ $post->saved_by_users_count }}
                &middot; {{ $post->show_seat && $post->user->seat_number ? 'Seat '.$post->user->seat_number : 'Anonymous seat' }}
            </small>
        </div>

        <div class="post-actions">
            @can('update', $post)
                <a href="{{ route('posts.edit', $post) }}" role="button" class="secondary outline">Edit</a>
            @endcan

            <form method="POST" action="{{ route('posts.like', $post) }}">
                @csrf
                <button type="submit" @class(['outline' => ! $likedIds->contains($post->id)]) aria-pressed="{{ $likedIds->contains($post->id) ? 'true' : 'false' }}">
                    &hearts; {{ $likedIds->contains($post->id) ? 'Liked' : 'Like' }}
                </button>
            </form>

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
