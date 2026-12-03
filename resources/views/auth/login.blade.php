@extends('layouts.auth')

@section('title', 'Log In')

@section('content')
    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field">
            <label for="login">Email / Username</label>
            <input type="text" id="login" name="login" value="{{ old('login') }}"
                   placeholder="writer@obsidian.lore" required autofocus autocomplete="username">
            @error('login')
                <div class="err">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="password">Password</label>
            <div class="pw">
                <input type="password" id="password" name="password" required autocomplete="current-password">
                <x-password-toggle target="password" />
            </div>
            @error('password')
                <div class="err">{{ $message }}</div>
            @enderror
        </div>

        <div class="check field">
            <input type="checkbox" id="remember" name="remember" value="1" checked>
            <label for="remember" style="margin:0">Remember me on this device</label>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Log in to Your Account</button>
    </form>
@endsection
