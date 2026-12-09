@extends('layouts.app')

@section('content')
    <h1>Flight {{ auth()->user()->flight_number ?? 'unknown' }}</h1>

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
            <p>Live flight data is not available right now.</p>
        @endif

        <footer>
            <small class="muted">Live data from aviationstack, refreshed every 10 minutes.</small>
        </footer>
    </article>
@endsection
