<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_register_as_peserta(): void
    {
        $this->post('/daftar', [
            'name' => 'Pak Budi',
            'email' => 'budi@example.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('home'));

        $user = User::firstWhere('email', 'budi@example.test');
        $this->assertSame(Role::Peserta, $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_pick_admin_role_when_registering(): void
    {
        $this->post('/daftar', [
            'name' => 'Nakal',
            'email' => 'nakal@example.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'admin',
        ]);

        $this->assertSame(Role::Peserta, User::firstWhere('email', 'nakal@example.test')->role);
    }

    public function test_user_can_login_and_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->post('/masuk', ['email' => $user->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');

        $this->post('/masuk', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_guest_is_redirected_from_protected_pages(): void
    {
        $this->get('/pendaftaran-saya')->assertRedirect(route('login'));
    }
}
