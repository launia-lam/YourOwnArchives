<!DOCTYPE html>
<html lang="EN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Home') — Your Own Archive</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Newsreader:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/codex.css') }}">
</head>
<body>
<header class="topbar">
    <a href="{{ route('home') }}" class="brand">Your Own Archive<small>Write your own and share us your creativity</small></a>
    <nav>
        <a href="{{ route('home') }}">Explore</a>
        @auth
            <a href="{{ route('profile.show', auth()->user()->username) }}">Profile</a>
            <a class="btn btn-primary" href="{{ route('entries.create') }}">+ Add Entry</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-ghost">Log out</button>
            </form>
        @else
            <a href="{{ route('login') }}">Log in</a>
            <a class="btn btn-primary" href="{{ route('register') }}">Register</a>
        @endauth
    </nav>
</header>

<main class="container">
    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="flash flash-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="footer">Explore &middot; Write &middot; Share</footer>
</body>
</html>
