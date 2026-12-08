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
        </article>
    @empty
        <p>You have no notifications yet.</p>
    @endforelse

    {{ $notifications->links('partials.pagination') }}
@endsection
