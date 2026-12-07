<section>
    <h2><small>Comments</small></h2>

    <ul class="comment-list" aria-live="polite">
        @foreach ($comments as $comment)
            @include('comments.item')
        @endforeach
    </ul>

    <form class="comment-form" method="POST" action="{{ $action }}">
        @csrf
        <label for="{{ $formId }}">Add a comment</label>
        <fieldset role="group">
            <input id="{{ $formId }}" name="body" type="text" maxlength="500" required>
            <button type="submit">Post</button>
        </fieldset>
        <small class="comment-error" role="alert"></small>
    </form>
</section>
