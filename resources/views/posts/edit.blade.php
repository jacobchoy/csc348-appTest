@extends('layouts.app')

@section('content')
    <h1>Edit post</h1>

    <form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('posts.form')

        <button type="submit">Save changes</button>
    </form>
@endsection
