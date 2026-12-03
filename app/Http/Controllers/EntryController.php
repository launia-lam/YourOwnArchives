<?php

namespace App\Http\Controllers;

use App\Models\Entry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EntryController extends Controller
{
    // READ (publik)
    public function show(Entry $entry)
    {
        Gate::authorize('view', $entry);

        $entry->load('user');

        return view('entries.show', compact('entry'));
    }

    // CREATE
    public function create(Request $request)
    {
        $category = $request->query('category');
        $entry = new Entry([
            'category'     => array_key_exists($category, Entry::CATEGORIES) ? $category : 'character',
            'is_published' => true,
        ]);

        return view('entries.form', compact('entry'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('entries');
        }

        $entry = $request->user()->entries()->create($data);

        return redirect()->route('entries.show', $entry)->with('status', 'Entry created successfully.');
    }

    // UPDATE
    public function edit(Entry $entry)
    {
        Gate::authorize('update', $entry);

        return view('entries.form', compact('entry'));
    }

    public function update(Request $request, Entry $entry): RedirectResponse
    {
        Gate::authorize('update', $entry);

        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            if ($entry->image) {
                Storage::delete($entry->image);
            }
            $data['image'] = $request->file('image')->store('entries');
        }

        $entry->update($data);

            return redirect()->route('entries.show', $entry)->with('status', 'Entry updated successfully.');
        }

    // DELETE
    public function destroy(Entry $entry): RedirectResponse
    {
        Gate::authorize('delete', $entry);

        if ($entry->image) {
            Storage::delete($entry->image);
        }
        $username = $entry->user->username;
        $entry->delete();

        return redirect()->route('profile.show', $username)->with('status', 'Entry deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(array_keys(Entry::CATEGORIES))],
            'title'    => ['required', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:160'],
            'summary'  => ['nullable', 'string', 'max:500'],
            'content'  => ['nullable', 'string'],
            'image'    => ['nullable', 'image', 'max:2048'],
        ]);

        unset($data['image']); // file diproses terpisah
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
