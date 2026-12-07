@csrf

<label for="content">Post</label>
<textarea
    id="content"
    name="content"
    rows="4"
    @error('content') aria-invalid="true" aria-describedby="content-error" @enderror
>{{ old('content', $post->content ?? '') }}</textarea>
@error('content')
    <small id="content-error">{{ $message }}</small>
@enderror

<label for="category">Category</label>
<select
    id="category"
    name="category"
    @error('category') aria-invalid="true" aria-describedby="category-error" @enderror
>
    @foreach (['general' => 'General', 'announcement' => 'Announcement', 'seat_swap' => 'Seat swap'] as $value => $label)
        <option value="{{ $value }}" @selected(old('category', $post->category ?? '') === $value)>{{ $label }}</option>
    @endforeach
</select>
@error('category')
    <small id="category-error">{{ $message }}</small>
@enderror
