@extends('layouts.codex')

@section('title', $entry->title)

@section('content')
    <div class="entry-hero"
        @if ($entry->imageUrl()) style="background-image:url('{{ $entry->imageUrl() }}')" @endif></div>

    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;flex-wrap:wrap">
        <div>
            <span class="tag">{{ $entry->categoryLabel() }}</span>
            @unless ($entry->is_published)
                <span class="tag tag-draft">Draft</span>
            @endunless
            <h1>{{ $entry->title }}</h1>
            @if ($entry->subtitle)
                <p class="muted">{{ $entry->subtitle }}</p>
            @endif
            <p class="muted small">
                by <a href="{{ route('profile.show', $entry->user->username) }}">{{ $entry->user->name }}</a>
                &middot; Updated {{ $entry->updated_at->diffForHumans() }}
            </p>
        </div>

        @can('update', $entry)
            <div class="actions">
                <a class="btn btn-primary" href="{{ route('entries.edit', $entry) }}">Edit</a>
                <form method="POST" action="{{ route('entries.destroy', $entry) }}"
                      onsubmit="return confirm('Delete this entry?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        @endcan
    </div>

    @if ($entry->summary)
        <p class="prose"><em>{{ $entry->summary }}</em></p>
    @endif

    <div class="prose">{!! nl2br(e($entry->content)) !!}</div>

    <p><a href="{{ route('profile.show', ['user' => $entry->user->username, 'tab' => $entry->category]) }}">&larr; Back to Archive</a></p>
@endsection
