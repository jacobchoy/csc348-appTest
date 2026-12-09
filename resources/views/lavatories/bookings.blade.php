<section class="bookings">
    <h2>Bookings</h2>

    @if ($lavatory->bookings->isEmpty())
        <p class="muted">No upcoming bookings.</p>
    @else
        <ul class="booking-list">
            @foreach ($lavatory->bookings as $booking)
                <li>
                    <strong>{{ $booking->booked_for->format('H:i') }}</strong>

                    @if ($booking->user_id === auth()->id())
                        &middot; your booking
                        <form method="POST" action="{{ route('bookings.destroy', $booking) }}" class="inline-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="secondary outline">Cancel</button>
                        </form>
                    @else
                        &middot; booked
                    @endif
                </li>
            @endforeach
        </ul>
    @endif

    @if ($lavatory->status === 'out_of_service')
        <p class="muted">Out of service, can't be booked right now.</p>
    @else
        @php
            // hide times that are already taken for this lavatory
            $taken = $lavatory->bookings->map(fn ($booking) => $booking->booked_for->format('Y-m-d H:i:s'));
        @endphp

        <form method="POST" action="{{ route('lavatories.bookings.store', $lavatory) }}">
            @csrf
            <fieldset role="group">
                <select name="booked_for" aria-label="Pick a time to book {{ $lavatory->location }}">
                    @foreach ($slots as $slot)
                        @unless ($taken->contains($slot->format('Y-m-d H:i:s')))
                            <option value="{{ $slot->format('Y-m-d H:i:s') }}">{{ $slot->format('H:i') }}</option>
                        @endunless
                    @endforeach
                </select>
                <button type="submit">Book</button>
            </fieldset>
        </form>
    @endif
</section>
