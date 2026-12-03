@props(['entry', 'showAuthor' => false])

<article class="card entry-card">
    <a href="{{ route('entries.show', $entry) }}" class="entry-thumb"
       @if ($entry->imageUrl()) style="background-image:url('{{ $entry->imageUrl() }}')" @endif></a>
    <div class="card-body">
        <div>
            <span class="tag">{{ $entry->categoryLabel() }}</span>
            @unless ($entry->is_published)
                <span class="tag tag-draft">Draft</span>
            @endunless
        </div>
        <h3><a href="{{ route('entries.show', $entry) }}">{{ $entry->title }}</a></h3>
        @if ($entry->subtitle)
            <p class="muted small">{{ $entry->subtitle }}</p>
        @endif
        @if ($entry->summary)
            <p class="small">{{ \Illuminate\Support\Str::limit($entry->summary, 110) }}</p>
        @endif
        @if ($showAuthor)
            <p class="muted small">by <a href="{{ route('profile.show', $entry->user->username) }}">{{ $entry->user->name }}</a></p>
        @endif
        <div class="actions">
            <a class="btn btn-ghost" href="{{ route('entries.show', $entry) }}">Open</a>
            @can('update', $entry)
                <a class="btn btn-ghost" href="{{ route('entries.edit', $entry) }}">Edit</a>
            @endcan
        </div>
    </div>
</article>
