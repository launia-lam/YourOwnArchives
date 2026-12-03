<?php

namespace App\Policies;

use App\Models\Entry;
use App\Models\User;

class EntryPolicy
{
    // Entri terbit bisa dilihat siapa saja; draf hanya oleh pemiliknya.
    public function view(?User $user, Entry $entry): bool
    {
        return $entry->is_published || ($user && $user->id === $entry->user_id);
    }

    public function create(User $user): bool
    {
        return true;
    }

    // Hanya pemilik yang boleh mengubah / menghapus.
    public function update(User $user, Entry $entry): bool
    {
        return $user->id === $entry->user_id;
    }

    public function delete(User $user, Entry $entry): bool
    {
        return $user->id === $entry->user_id;
    }
}
