<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_creates_user_with_username_and_logs_in(): void
    {
        $response = $this->post(route('register'), [
            'name'                  => 'Aethel Gard',
            'email'                 => 'aethel@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('email', 'aethel@example.com')->firstOrFail();

        $this->assertSame('aethel-gard', $user->username);
        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('profile.show', $user->username));
    }

    public function test_register_accepts_custom_username(): void
    {
        $this->post(route('register'), [
            'name'                  => 'Aethel Gard',
            'username'              => 'lore-architect',
            'email'                 => 'aethel@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertDatabaseHas('users', ['email' => 'aethel@example.com', 'username' => 'lore-architect']);
    }

    public function test_login_with_email_then_logout(): void
    {
        $user = User::factory()->create();

        $this->post(route('login'), ['login' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_login_with_username(): void
    {
        $user = User::factory()->create();

        $this->post(route('login'), ['login' => $user->username, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->from(route('login'))
            ->post(route('login'), ['login' => $user->email, 'password' => 'salah'])
            ->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
