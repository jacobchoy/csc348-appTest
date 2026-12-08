@extends('layouts.app')

@section('content')
    <h1>New post</h1>

    <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
        @include('posts.form')

        <button type="submit">Create post</button>
    </form>
@endsection
