@extends('layouts.codex')

@section('title', $entry->exists ? 'Edit Entri' : 'Tambah Entri')

@section('content')
    <h1>{{ $entry->exists ? 'Edit Entri' : 'Tambah Entri' }}</h1>

    <form method="POST"
          action="{{ $entry->exists ? route('entries.update', $entry) : route('entries.store') }}"
          enctype="multipart/form-data" class="form panel">
        @csrf
        @if ($entry->exists)
            @method('PUT')
        @endif

        <div>
            <label for="category">Category</label>
            <select id="category" name="category" required>
                @foreach (\App\Models\Entry::CATEGORIES as $key => $label)
                    <option value="{{ $key }}" @selected(old('category', $entry->category) === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="title">Title / Name</label>
            <input type="text" id="title" name="title" value="{{ old('title', $entry->title) }}" required>
        </div>
        <div>
            <label for="subtitle">Subtitle (role, title, region type)</label>
            <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $entry->subtitle) }}">
        </div>
        <div>
            <label for="summary">Short Summary</label>
            <textarea id="summary" name="summary" style="min-height:80px">{{ old('summary', $entry->summary) }}</textarea>
        </div>
        <div>
            <label for="content">Full Content (Background, All about this)</label>
            <textarea id="content" name="content" style="min-height:240px">{{ old('content', $entry->content) }}</textarea>
        </div>
        <div>
            <label for="image">Image @if ($entry->image) (already exists, upload to replace) @endif</label>
            <input type="file" id="image" name="image" accept="image/*">
        </div>
        <div class="check">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" id="is_published" name="is_published" value="1"
                   @checked(old('is_published', $entry->is_published))>
            <label for="is_published" style="margin:0">Publish (visible to others)</label>
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">{{ $entry->exists ? 'Save Changes' : 'Create Entry' }}</button>
            <a class="btn btn-ghost"
               href="{{ $entry->exists ? route('entries.show', $entry) : route('profile.show', auth()->user()->username) }}">Cancel</a>
        </div>
    </form>
@endsection
