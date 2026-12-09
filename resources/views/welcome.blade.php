@extends('layouts.app')

@section('content')
    <h1>{{ config('app.name') }} feed</h1>

    @if ($posts->isEmpty())
        <p>No posts have been created yet.</p>
    @else
        @foreach ($posts as $post)
            @include('posts.card')
        @endforeach

        {{ $posts->links('partials.pagination') }}
    @endif
@endsection
