<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="container site-header">
        <div class="topbar">
            <a href="{{ route('home') }}" class="brand">{{ config('app.name') }}</a>

            <div class="topbar-user">
                <span>Signed in as <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="secondary">Log out</button>
                </form>
            </div>
        </div>

        <nav class="tabs" aria-label="Main navigation">
            <a href="{{ route('home') }}" class="tab" @if (request()->routeIs('home')) aria-current="page" @endif>Feed</a>
            <a href="{{ route('posts.create') }}" class="tab" @if (request()->routeIs('posts.create')) aria-current="page" @endif>New post</a>
            <a href="{{ route('lavatories.index') }}" class="tab" @if (request()->routeIs('lavatories.*')) aria-current="page" @endif>Lavatories</a>
            <a href="{{ route('flight.show') }}" class="tab" @if (request()->routeIs('flight.show')) aria-current="page" @endif>Flight info</a>
            <a href="{{ route('notifications.index') }}" class="tab" @if (request()->routeIs('notifications.index')) aria-current="page" @endif>
                Notifications
                @if ($unread = auth()->user()->unreadNotifications()->count())
                    <span class="badge">{{ $unread }}</span>
                @endif
            </a>
            <a href="{{ route('users.show', auth()->user()) }}" class="tab" @if (request()->is('users/'.auth()->id())) aria-current="page" @endif>My profile</a>
        </nav>
    </header>

    <main class="container">
        @if (session('status'))
            <p role="status" class="flash">{{ session('status') }}</p>
        @endif

        @yield('content')
    </main>

    <script src="{{ asset('js/comments.js') }}"></script>
</body>
</html>
