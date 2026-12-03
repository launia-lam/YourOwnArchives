@extends('layouts.codex')

@section('title', 'Home')

@section('content')
    <section class="hero">
        <h1>The Archive for People's Creativity</h1>
        @guest
            <p>
                <a class="btn btn-primary" href="{{ route('register') }}">Register</a>
                <a class="btn btn-ghost" href="{{ route('login') }}">Log in</a>
            </p>
        @else
            <p><a class="btn btn-primary" href="{{ route('profile.show', auth()->user()->username) }}">Go to My Profile</a></p>
        @endguest
    </section>

    <h2 class="section-title">Creators</h2>
    @if ($creators->isEmpty())
        <div class="empty">Sorry! No one has made their profile. Come be the first now!</div>
    @else
        <div class="grid">
            @foreach ($creators as $creator)
                <a href="{{ route('profile.show', $creator->username) }}" class="card card-body" style="color:inherit">
                    <h3>{{ $creator->name }}</h3>
                    <p class="muted small">&#64;{{ $creator->username }}</p>
                    <p class="small">{{ \Illuminate\Support\Str::limit($creator->world_title ?: $creator->bio, 90) }}</p>
                    <span class="tag">{{ $creator->entries_count }} Entries</span>
                </a>
            @endforeach
        </div>
    @endif

    <h2 class="section-title">Latest Entries</h2>
    @if ($latest->isEmpty())
        <div class="empty">Sorry! No entries yet. Come sumbit yours!</div>
    @else
        <div class="grid">
            @foreach ($latest as $entry)
                <x-entry-card :entry="$entry" :show-author="true" />
            @endforeach
        </div>
    @endif
@endsection
