@extends('layouts.app')

@section('content')
    <p><a href="{{ route('home') }}">&larr; Back to feed</a></p>

    <h1>Post by {{ $post->user->name }}</h1>

    @include('posts.card')
@endsection
