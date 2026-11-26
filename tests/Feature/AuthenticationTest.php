<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('lapangan.index'))->assertRedirectToRoute('login');
        $this->get(route('pelanggan.index'))->assertRedirectToRoute('login');
    }

    public function test_login_page_is_rendered(): void
    {
        $this->get(route('login'))->assertOk()->assertSeeText('Masuk ke akun');
    }

    public function test_login_redirects_lapangan(): void
    {
        $user = User::factory()->create(['email' => 'admin@example.com', 'password' => 'password123']);

        $this->post(route('login.store'), [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ])->assertRedirectToRoute('lapangan.index');

        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_logout_ends_session(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('logout'))->assertRedirectToRoute('login');
        $this->assertGuest();
    }
}
