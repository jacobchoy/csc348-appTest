<section class="comments">
    <h2>Comments</h2>

    <ul class="comment-list" aria-live="polite">
        @foreach ($comments as $comment)
            @include('comments.item')
        @endforeach
    </ul>

    <form class="comment-form" method="POST" action="{{ $action }}">
        @csrf
        <label for="{{ $formId }}" class="visually-hidden">Add a comment</label>
        <fieldset role="group">
            <input id="{{ $formId }}" name="body" type="text" maxlength="500" placeholder="Add a comment..." required>
            <button type="submit">Post</button>
        </fieldset>
        <small class="comment-error" role="alert"></small>
    </form>
</section>
