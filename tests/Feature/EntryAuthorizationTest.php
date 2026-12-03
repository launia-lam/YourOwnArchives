<?php

namespace Tests\Feature;

use App\Models\Entry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EntryAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function makeEntry(User $owner, bool $published = true): Entry
    {
        return Entry::create([
            'user_id'      => $owner->id,
            'category'     => 'character',
            'title'        => 'Lord Vane',
            'is_published' => $published,
        ]);
    }

    public function test_non_owner_cannot_edit_update_or_delete(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $entry = $this->makeEntry($owner);

        $this->actingAs($other)->get(route('entries.edit', $entry))->assertForbidden();
        $this->actingAs($other)
            ->put(route('entries.update', $entry), ['category' => 'character', 'title' => 'Hack'])
            ->assertForbidden();
        $this->actingAs($other)->delete(route('entries.destroy', $entry))->assertForbidden();

        $this->actingAs($owner)->get(route('entries.edit', $entry))->assertOk();
    }

    public function test_owner_can_create_update_and_delete(): void
    {
        $owner = User::factory()->create();

        $this->actingAs($owner)
            ->post(route('entries.store'), ['category' => 'location', 'title' => 'High Spire', 'is_published' => 1])
            ->assertRedirect();

        $entry = Entry::firstOrFail();

        $this->actingAs($owner)
            ->put(route('entries.update', $entry), ['category' => 'location', 'title' => 'Obsidian Spire'])
            ->assertRedirect();
        $this->assertSame('Obsidian Spire', $entry->fresh()->title);

        $this->actingAs($owner)->delete(route('entries.destroy', $entry))->assertRedirect();
        $this->assertDatabaseCount('entries', 0);
    }

    public function test_guest_sees_published_but_not_draft(): void
    {
        $owner = User::factory()->create();
        $published = $this->makeEntry($owner, true);
        $draft = $this->makeEntry($owner, false);

        $this->get(route('entries.show', $published))->assertOk();
        $this->get(route('entries.show', $draft))->assertForbidden();
        $this->get(route('entries.edit', $published))->assertRedirect(route('login'));
    }
}
