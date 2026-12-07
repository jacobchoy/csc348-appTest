<li>
    <strong>{{ $comment->user->name }}</strong>
    <small>{{ $comment->created_at->diffForHumans() }}</small>
    @can('update', $comment)
        <small><a href="{{ route('comments.edit', $comment) }}">Edit</a></small>
    @endcan
    <br>
    {{ $comment->body }}
</li>
