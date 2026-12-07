@extends('layouts.app')

@section('content')
    <h1>Edit comment</h1>

    <form method="POST" action="{{ route('comments.update', $comment) }}">
        @csrf
        @method('PUT')

        <label for="body">Comment</label>
        <textarea
            id="body"
            name="body"
            rows="3"
            @error('body') aria-invalid="true" aria-describedby="body-error" @enderror
        >{{ old('body', $comment->body) }}</textarea>
        @error('body')
            <small id="body-error">{{ $message }}</small>
        @enderror

        <button type="submit">Save changes</button>
    </form>
@endsection
