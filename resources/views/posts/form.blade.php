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

<label for="image">Image (optional, max 2MB)</label>
@if (isset($post) && $post->image_path)
    <img src="{{ asset('storage/'.$post->image_path) }}" alt="Current image for this post" style="max-height: 150px;">
@endif
<input
    id="image"
    name="image"
    type="file"
    accept="image/*"
    @error('image') aria-invalid="true" aria-describedby="image-error" @enderror
>
@error('image')
    <small id="image-error">{{ $message }}</small>
@enderror

<label>
    <input
        type="checkbox"
        name="show_seat"
        value="1"
        @checked(old('show_seat', $post->show_seat ?? false))
    >
    {{-- when editing, it's the post author's seat (an attendant might be editing it) --}}
    Show seat number ({{ isset($post) ? $post->user->seat_number : auth()->user()->seat_number }}) on this post. Leave unticked to stay anonymous.
</label>
