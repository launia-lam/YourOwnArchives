<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'username',
        'bio',
        'avatar',
        'banner',
        'world_title',
        'world_summary',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        // Buat username otomatis saat registrasi (form Breeze tidak perlu diubah).
        static::creating(function (User $user) {
            if (empty($user->username)) {
                $base = Str::slug($user->name) ?: 'creator';
                $username = $base;
                $i = 1;
                while (static::where('username', $username)->exists()) {
                    $username = $base . '-' . $i++;
                }
                $user->username = $username;
            }
        });
    }

    public function entries(): HasMany
    {
        return $this->hasMany(Entry::class);
    }

    public function avatarUrl(): ?string
    {
        return $this->avatar ? Storage::url($this->avatar) : null;
    }

    public function bannerUrl(): ?string
    {
        return $this->banner ? Storage::url($this->banner) : null;
    }
}
