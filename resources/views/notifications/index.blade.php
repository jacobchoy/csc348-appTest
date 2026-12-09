@extends('layouts.app')

@section('content')
    <h1>Notifications</h1>

    @forelse ($notifications as $notification)
        <article>
            <p>
                @if (! $notification->read_at)
                    <mark>New</mark>
                @endif
                <a href="{{ route('users.show', $notification->data['commenter_id']) }}">{{ $notification->data['commenter_name'] }}</a>
                commented on your post "{{ $notification->data['post_preview'] }}":
            </p>
            <blockquote>{{ $notification->data['comment'] }}</blockquote>
            <small class="muted">{{ $notification->created_at->diffForHumans() }}</small>
            {{-- older notifications might not have a post_id saved --}}
            @if (isset($notification->data['post_id']))
                <a href="{{ route('posts.show', $notification->data['post_id']) }}" role="button" class="outline view-post">View post</a>
            @endif
        </article>
    @empty
        <p>You have no notifications yet.</p>
    @endforelse

    {{ $notifications->links('partials.pagination') }}
@endsection
