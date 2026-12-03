<!DOCTYPE html>
<html lang="EN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Log in') — Your Own Archive</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Newsreader:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/codex.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-body">


<main class="auth-shell">
    <a class="auth-back" href="{{ route('home') }}">&larr; Go back to Home Page</a>

    <nav class="auth-tabs">
        <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Log in Your Account</a>
        <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}">Create New Account</a>
    </nav>

    <div class="auth-card">
        @yield('content')
    </div>

</main>



<script>
    function togglePw(id, btn) {
        var input = document.getElementById(id);
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.querySelector('.eye').style.display = show ? 'none' : 'block';
        btn.querySelector('.eye-off').style.display = show ? 'block' : 'none';
        var label = show ? 'Hide password' : 'Show password';
        btn.setAttribute('aria-label', label);
        btn.setAttribute('title', label);
        }
</script>
</body>
</html>
