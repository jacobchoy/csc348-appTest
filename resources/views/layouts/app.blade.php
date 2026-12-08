<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="container">
        <nav aria-label="Primary navigation">
            <ul>
                <li><a href="{{ route('home') }}"><strong>Plane App</strong></a></li>
                <li><a href="{{ route('posts.create') }}">New post</a></li>
                <li><a href="{{ route('lavatories.index') }}">Lavatories</a></li>
                <li>
                    <a href="{{ route('notifications.index') }}">
                        Notifications
                        @if ($unread = auth()->user()->unreadNotifications()->count())
                            <mark>{{ $unread }}</mark>
                        @endif
                    </a>
                </li>
            </ul>
            <ul>
                <li><a href="{{ route('users.show', auth()->user()) }}">{{ auth()->user()->name }}</a> ({{ auth()->user()->role }})</li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="secondary">Log out</button>
                    </form>
                </li>
            </ul>
        </nav>
    </header>

    <main class="container">
        @if (session('status'))
            <p role="status"><mark>{{ session('status') }}</mark></p>
        @endif

        @yield('content')
    </main>

    <script src="{{ asset('js/comments.js') }}"></script>
</body>
</html>
