<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_log_in(): void
    {
        $this->post('/register', [
            'username' => 'maria', 'email' => 'maria@example.com',
            'password' => 'maria', 'password_confirmation' => 'maria',
        ])->assertRedirect('/login');

        $user = User::firstWhere('username', 'maria');
        $this->assertTrue(Hash::check('maria', $user->password)); // в базе хэш, а не сам пароль
        $this->assertFalse($user->isAdmin());

        $this->post('/login', ['username' => 'maria', 'password' => 'maria'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_is_validated(): void
    {
        User::factory()->create(['username' => 'ivan']);

        $this->post('/register', [
            'username' => 'ivan', 'email' => 'не адрес', 'password' => 'secret', 'password_confirmation' => 'other',
        ])->assertSessionHasErrors(['username', 'email', 'password']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_wrong_password_and_blocked_user_are_rejected(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['username' => $user->username, 'password' => 'wrong'])->assertSessionHas('error');
        $this->assertGuest();

        $user->forceFill(['enabled' => false])->save();
        $this->post('/login', ['username' => $user->username, 'password' => 'password'])->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_blocked_user_is_logged_out(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['enabled' => false])->save();

        $this->actingAs($user)->get('/profile')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_user_can_log_out(): void
    {
        $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_profile_and_password_can_be_changed(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->put('/profile', ['display_name' => 'Мария', 'email' => 'new@example.com'])->assertSessionHasNoErrors();
        $this->assertSame('Мария', $user->refresh()->visible_name);

        $this->put('/profile/password', [
            'current_password' => 'wrong', 'new_password' => 'new-pass', 'new_password_confirmation' => 'new-pass',
        ])->assertSessionHasErrors('current_password');

        $this->put('/profile/password', [
            'current_password' => 'password', 'new_password' => 'new-pass', 'new_password_confirmation' => 'new-pass',
        ])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('new-pass', $user->refresh()->password));
        $this->get('/profile')->assertOk();
    }
}
