<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_log_in_and_reaches_the_dashboard(): void
    {
        $user = User::factory()->create(['password' => 'rahasia-banget']);

        $this->post('/login', ['email' => $user->email, 'password' => 'rahasia-banget'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create(['password' => 'rahasia-banget']);

        $this->from('/login')
            ->post('/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_guests_are_redirected_away_from_the_admin_panel(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_logged_in_users_are_sent_from_login_to_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/login')
            ->assertRedirect('/admin/dashboard');
    }

    public function test_registration_is_unavailable_while_disabled(): void
    {
        SiteSetting::current()->update(['registration_enabled' => false]);

        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Penyusup',
            'email' => 'penyusup@example.com',
            'password' => 'password-kuat-123',
            'password_confirmation' => 'password-kuat-123',
        ])->assertNotFound();

        $this->assertDatabaseMissing('users', ['email' => 'penyusup@example.com']);
    }

    public function test_registration_creates_a_regular_user_while_enabled(): void
    {
        SiteSetting::current()->update(['registration_enabled' => true]);

        $this->get('/register')->assertOk();

        $this->post('/register', [
            'name' => 'Warga Baru',
            'email' => 'warga@example.com',
            'password' => 'password-kuat-123',
            'password_confirmation' => 'password-kuat-123',
            'is_admin' => '1',
        ])->assertRedirect(route('admin.dashboard'));

        $user = User::query()->where('email', 'warga@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertFalse($user->isAdmin());
    }

    public function test_user_can_log_out(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
