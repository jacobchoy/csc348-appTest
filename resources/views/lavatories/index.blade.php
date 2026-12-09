@extends('layouts.app')

@section('content')
    <h1>Lavatories</h1>
    <p class="muted">Statuses update automatically every 5 seconds.</p>
    <p id="poll-error" role="alert"></p>

    @error('booked_for')
        <p class="error-box" role="alert">{{ $message }}</p>
    @enderror

    <div id="lavatory-list" data-statuses-url="{{ route('lavatories.statuses') }}">
    @foreach ($lavatories as $lavatory)
        <article data-lavatory-id="{{ $lavatory->id }}">
            <header class="post-header">
                <div>
                    <strong>{{ $lavatory->location }}</strong>
                    <br>
                    <small class="muted">{{ ucfirst($lavatory->gender_type) }}</small>
                </div>

                <span class="status status-{{ $lavatory->status }}" aria-live="polite">
                    {{ ucfirst(str_replace('_', ' ', $lavatory->status)) }}
                </span>
            </header>

            <p>
                Wait time: about <span class="wait-time">{{ $lavatory->latestLog?->wait_time_minutes ?? 0 }}</span> min
                <br>
                <small class="muted">Last updated <span class="updated">{{ $lavatory->updated_at->diffForHumans() }}</span></small>
            </p>

            @can('update', $lavatory)
                <form method="POST" action="{{ route('lavatories.status', $lavatory) }}">
                    @csrf
                    @method('PATCH')
                    <fieldset role="group">
                        <select name="status" aria-label="Status for {{ $lavatory->location }}">
                            @foreach (['vacant' => 'Vacant', 'occupied' => 'Occupied', 'out_of_service' => 'Out of service'] as $value => $label)
                                <option value="{{ $value }}" @selected($lavatory->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <input
                            type="number"
                            name="wait_time_minutes"
                            min="0"
                            max="60"
                            value="{{ $lavatory->latestLog?->wait_time_minutes ?? 0 }}"
                            aria-label="Wait time in minutes for {{ $lavatory->location }}"
                        >
                        <button type="submit">Update</button>
                    </fieldset>
                </form>
            @endcan

            @include('lavatories.bookings')

            <footer>
                @include('comments.section', [
                    'comments' => $lavatory->comments,
                    'action' => route('lavatories.comments.store', $lavatory),
                    'formId' => 'comment-lavatory-'.$lavatory->id,
                ])
            </footer>
        </article>
    @endforeach
    </div>

    <script src="{{ asset('js/lavatories.js') }}"></script>
@endsection
