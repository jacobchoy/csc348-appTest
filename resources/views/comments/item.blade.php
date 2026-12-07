<li>
    <strong><a href="{{ route('users.show', $comment->user) }}">{{ $comment->user->name }}</a></strong>
    <small>{{ $comment->created_at->diffForHumans() }}</small>
    @can('update', $comment)
        <small><a href="{{ route('comments.edit', $comment) }}">Edit</a></small>
    @endcan
    <br>
    {{ $comment->body }}
</li>
