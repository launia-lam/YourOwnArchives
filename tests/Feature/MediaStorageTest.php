<?php

namespace Tests\Feature;

use App\Models\Entry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaStorageTest extends TestCase
{
    use RefreshDatabase;

    public function test_entry_image_is_stored_replaced_and_deleted_on_configured_disk(): void
    {
        Storage::fake(config('filesystems.default'));

        $user = User::factory()->create();
        $firstImage = UploadedFile::fake()->image('cover.png');

        $this->actingAs($user)
            ->post(route('entries.store'), [
                'category' => 'character',
                'title' => 'Archivist',
                'image' => $firstImage,
                'is_published' => 1,
            ])
            ->assertRedirect();

        $entry = Entry::firstOrFail();
        $firstPath = $entry->image;

        $this->assertNotNull($firstPath);
        Storage::assertExists($firstPath);
        $this->assertSame(Storage::url($firstPath), $entry->imageUrl());

        $secondImage = UploadedFile::fake()->image('updated.png');

        $this->actingAs($user)
            ->put(route('entries.update', $entry), [
                'category' => 'character',
                'title' => 'Archivist',
                'image' => $secondImage,
                'is_published' => 1,
            ])
            ->assertRedirect();

        $secondPath = $entry->fresh()->image;
        $this->assertNotSame($firstPath, $secondPath);
        Storage::assertMissing($firstPath);
        Storage::assertExists($secondPath);

        $this->actingAs($user)
            ->delete(route('entries.destroy', $entry))
            ->assertRedirect();

        Storage::assertMissing($secondPath);
    }

    public function test_profile_avatar_and_banner_are_stored_and_replaced_on_configured_disk(): void
    {
        Storage::fake(config('filesystems.default'));

        $user = User::factory()->create();
        $avatar = UploadedFile::fake()->image('avatar.png');
        $banner = UploadedFile::fake()->image('banner.png');

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'username' => $user->username,
                'avatar' => $avatar,
                'banner' => $banner,
            ])
            ->assertRedirect();

        $user->refresh();
        $firstAvatar = $user->avatar;
        $firstBanner = $user->banner;

        Storage::assertExists($firstAvatar);
        Storage::assertExists($firstBanner);
        $this->assertSame(Storage::url($firstAvatar), $user->avatarUrl());
        $this->assertSame(Storage::url($firstBanner), $user->bannerUrl());

        $newAvatar = UploadedFile::fake()->image('avatar2.png');

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'username' => $user->username,
                'avatar' => $newAvatar,
            ])
            ->assertRedirect();

        $user->refresh();
        Storage::assertMissing($firstAvatar);
        Storage::assertExists($user->avatar);
        Storage::assertExists($firstBanner);
    }
}
