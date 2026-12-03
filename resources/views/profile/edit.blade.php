@extends('layouts.codex')

@section('title', 'Edit Profile')

@section('content')
    <h1>Edit Profile</h1>

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="form panel">
        @csrf
        @method('PATCH')

        <div>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
        </div>
        <div>
            <label for="username">Username (profile URL: /u/username)</label>
            <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required>
        </div>
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>
        <div>
            <label for="bio">Bio</label>
            <textarea id="bio" name="bio">{{ old('bio', $user->bio) }}</textarea>
        </div>
        <div>
            <label for="world_title">World Title</label>
            <input type="text" id="world_title" name="world_title" value="{{ old('world_title', $user->world_title) }}">
        </div>
        <div>
            <label for="world_summary">World Summary</label>
            <textarea id="world_summary" name="world_summary">{{ old('world_summary', $user->world_summary) }}</textarea>
        </div>
        <div>
            <label for="avatar">Profile Picture @if ($user->avatar) (already exists, upload to replace) @endif</label>
            <input type="file" id="avatar" name="avatar" accept="image/*">
        </div>
        <div>
            <label for="banner">Banner Image @if ($user->banner) (already exists, upload to replace) @endif</label>
            <input type="file" id="banner" name="banner" accept="image/*">
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a class="btn btn-ghost" href="{{ route('profile.show', $user->username) }}">Cancel</a>
        </div>
    </form>

    <h2>Change Password</h2>
    <form method="POST" action="{{ route('profile.password') }}" class="form panel">
        @csrf
        @method('PUT')
        <div>
            <label for="current_password">Current Password</label>
            <input type="password" id="current_password" name="current_password" autocomplete="current-password">
            @if ($errors->updatePassword->has('current_password'))
                <div class="err">{{ $errors->updatePassword->first('current_password') }}</div>
            @endif
        </div>
        <div>
            <label for="password">New Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password">
            @if ($errors->updatePassword->has('password'))
                <div class="err">{{ $errors->updatePassword->first('password') }}</div>
            @endif
        </div>
        <div>
            <label for="password_confirmation">Confirm New Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
        </div>
        <div><button type="submit" class="btn btn-ghost">Update Password</button></div>
    </form>

    <h2>Delete Account</h2>
    <form method="POST" action="{{ route('profile.destroy') }}" class="form panel"
          onsubmit="return confirm('Your Account and all entries will be deleted permanently. Continue?')">
        @csrf
        @method('DELETE')
        <div>
            <label for="delete_password">Enter password to confirm</label>
            <input type="password" id="delete_password" name="password">
            @if ($errors->userDeletion->has('password'))
                <div class="err">{{ $errors->userDeletion->first('password') }}</div>
            @endif
        </div>
        <div><button type="submit" class="btn btn-danger">Delete My Account</button></div>
    </form>
@endsection
