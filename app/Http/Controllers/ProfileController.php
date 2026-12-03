<?php

namespace App\Http\Controllers;

use App\Models\Entry;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    // Halaman profil publik: /u/{username}
    public function show(Request $request, User $user)
    {
        $isOwner = Auth::id() === $user->id;
        $tab = $request->query('tab', 'profil');
        $categories = Entry::CATEGORIES;

        $query = $user->entries()->latest();
        if (! $isOwner) {
            $query->published(); // pengunjung hanya melihat yang terbit
        }
        $all = $query->get();

        $counts = $all->groupBy('category')->map->count();
        $entries = array_key_exists($tab, $categories)
            ? $all->where('category', $tab)->values()
            : $all->take(3)->values();

        return view('profile.show', compact('user', 'isOwner', 'tab', 'categories', 'counts', 'entries'));
    }

    public function edit(Request $request)
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name'          => ['required', 'string', 'max:100'],
            'email'         => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'username'      => ['required', 'alpha_dash', 'max:40', Rule::unique('users')->ignore($user->id)],
            'bio'           => ['nullable', 'string', 'max:1000'],
            'world_title'   => ['nullable', 'string', 'max:150'],
            'world_summary' => ['nullable', 'string', 'max:2000'],
            'avatar'        => ['nullable', 'image', 'max:2048'],
            'banner'        => ['nullable', 'image', 'max:4096'],
        ]);

        unset($data['avatar'], $data['banner']);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars');
        }
        if ($request->hasFile('banner')) {
            if ($user->banner) {
                Storage::delete($user->banner);
            }
            $data['banner'] = $request->file('banner')->store('banners');
        }

        $user->fill($data);
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        $user->save();

        return redirect()->route('profile.show', $user->username)->with('status', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update(['password' => $data['password']]);

        return back()->with('status', 'Password updated successfully.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
