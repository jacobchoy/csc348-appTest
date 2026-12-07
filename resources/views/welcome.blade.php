@extends('layouts.app')

@section('content')
    <h1>Plane App feed</h1>

    @if ($posts->isEmpty())
        <p>No posts have been created yet.</p>
    @else
        @foreach ($posts as $post)
            <article>
                <header>
                    <strong>{{ $post->user->name }}</strong>
                    <small>{{ $post->created_at->diffForHumans() }}</small>
                </header>

                <p>{{ $post->content }}</p>

                <footer>
                    <small>Category: {{ str_replace('_', ' ', $post->category) }}</small>

                    @can('update', $post)
                        <a href="{{ route('posts.edit', $post) }}">Edit</a>
                    @endcan
                </footer>

                @include('comments.section', [
                    'comments' => $post->comments,
                    'action' => route('posts.comments.store', $post),
                    'formId' => 'comment-post-'.$post->id,
                ])
            </article>
        @endforeach

        {{ $posts->links('partials.pagination') }}
    @endif
@endsection
