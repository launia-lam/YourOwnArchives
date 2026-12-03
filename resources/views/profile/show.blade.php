@extends('layouts.codex')

@section('title', $user->name)

@section('content')
    {{-- Banner + avatar (sesuai wireframe) --}}
    <section class="banner"
        @if ($user->bannerUrl()) style="background-image:url('{{ $user->bannerUrl() }}')" @endif>
        <div class="avatar">
            @if ($user->avatarUrl())
                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}">
            @else
                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
            @endif
        </div>
        @if ($isOwner)
            <a class="icon-btn" href="{{ route('profile.edit') }}">&#9998; Edit Profile</a>
        @endif
    </section>

    {{-- Tab --}}
    <nav class="tabs">
        <a href="{{ route('profile.show', ['user' => $user->username]) }}"
           class="{{ $tab === 'profil' || ! array_key_exists($tab, $categories) ? 'active' : '' }}">Profile</a>
        @foreach ($categories as $key => $label)
            <a href="{{ route('profile.show', ['user' => $user->username, 'tab' => $key]) }}"
               class="{{ $tab === $key ? 'active' : '' }}">
                {{ $label }} <span class="count">{{ $counts[$key] ?? 0 }}</span>
            </a>
        @endforeach
    </nav>

    <div class="profile-body">
        <div>
            @if (array_key_exists($tab, $categories))
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem">
                    <h2 style="margin:0">{{ $categories[$tab] }}</h2>
                    @if ($isOwner)
                        <a class="btn btn-primary" href="{{ route('entries.create', ['category' => $tab]) }}">+ Add Entry</a>
                    @endif
                </div>
                @if ($entries->isEmpty())
                    <div class="empty">No entries yet in this category.</div>
                @else
                    <div class="grid">
                        @foreach ($entries as $entry)
                            <x-entry-card :entry="$entry" />
                        @endforeach
                    </div>
                @endif
            @else
                <div class="panel">
                    <h1>{{ $user->world_title ?: $user->name . "'s World" }}</h1>
                    <p class="prose">{!! nl2br(e($user->world_summary ?: 'World summary not yet written.')) !!}</p>
                </div>

                <h2>Latest Entries</h2>
                @if ($entries->isEmpty())
                    <div class="empty">No entries yet.</div>
                @else
                    <div class="grid">
                        @foreach ($entries as $entry)
                            <x-entry-card :entry="$entry" />
                        @endforeach
                    </div>
                @endif
            @endif
        </div>

        <aside>
            <div class="panel">
                <h2>{{ $user->name }}</h2>
                <p class="muted small">&#64;{{ $user->username }}</p>
                <p class="small">{!! nl2br(e($user->bio ?: 'No bio yet.')) !!}</p>
                <div class="stats">
                    @foreach ($categories as $key => $label)
                        <div class="stat"><b>{{ $counts[$key] ?? 0 }}</b><span class="muted small">{{ $label }}</span></div>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
@endsection
