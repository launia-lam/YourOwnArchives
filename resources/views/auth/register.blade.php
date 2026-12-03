@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="field">
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name')
                <div class="err">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="username">Username (optional)</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}"
                   placeholder="automatically generated from your name if left blank" autocomplete="nickname">
            @error('username')
                <div class="err">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   placeholder="writer@obsidian.lore" required autocomplete="email">
            @error('email')
                <div class="err">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="password">Password (8 characters or more)</label>
            <div class="pw">
                <input type="password" id="password" name="password" required autocomplete="new-password">
                <x-password-toggle target="password" />
            </div>
            @error('password')
                <div class="err">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Confirm Password</label>
            <div class="pw">
                <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                <x-password-toggle target="password_confirmation" />
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Create Account</button>
    </form>
@endsection
