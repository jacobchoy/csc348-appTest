@extends('layouts.app')

@section('content')
    <h1>Flight {{ $flightNumber ?? 'unknown' }}</h1>

    @if ($searched)
        <p><a href="{{ route('flight.show') }}">&larr; Back to our flight</a></p>
    @else
        <p class="muted">This is the flight you're on.</p>
    @endif

    <form method="GET" action="{{ route('flight.show') }}" role="search">
        <label for="code">Look up another flight</label>
        <fieldset role="group">
            <input id="code" name="code" type="text" placeholder="e.g. BA117" value="{{ $searched }}" maxlength="8" @error('code') aria-invalid="true" aria-describedby="code-error" @enderror>
            <button type="submit">Search</button>
        </fieldset>
        @error('code')
            <small id="code-error">{{ $message }}</small>
        @enderror
    </form>

    <article>
        @if ($flight)
            <h2 class="flight-route">{{ $flight['from'] }} &rarr; {{ $flight['to'] }}</h2>

            <div class="grid">
                <div>
                    <small class="muted">Altitude</small><br>
                    <strong class="flight-stat">{{ $flight['altitude'] !== null ? number_format($flight['altitude']).' m' : 'Not available' }}</strong>
                </div>
                <div>
                    <small class="muted">Speed</small><br>
                    <strong class="flight-stat">{{ $flight['speed'] !== null ? number_format($flight['speed']).' km/h' : 'Not available' }}</strong>
                </div>
                <div>
                    <small class="muted">Estimated arrival</small><br>
                    <strong class="flight-stat">{{ $flight['eta'] ?? 'Not available' }}</strong>
                </div>
            </div>
        @else
            @if ($searched)
                <p>We couldn't find flight {{ $searched }}. Check the code and try again.</p>
            @else
                <p>Live flight data is not available right now.</p>
            @endif
        @endif

        <footer>
            <small class="muted">Live data from aviationstack, refreshed every 10 minutes.</small>
        </footer>
    </article>
@endsection
