<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_customer_pages(): void
    {
        $response = $this->get(route('pelanggan.index'));

        $response->assertRedirectToRoute('login');
    }

    public function test_login_page_is_rendered_for_guests(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()->assertSeeText('Masuk ke akun');
    }

    public function test_registration_page_is_rendered_for_guests(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk()->assertSeeText('Buat akun');
    }

    public function test_registration_creates_an_account_and_authenticates_the_user(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Ayu Pratama',
            'email' => 'ayu@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirectToRoute('pelanggan.index');
        $this->assertDatabaseHas('users', ['email' => 'ayu@example.com']);
        $this->assertAuthenticated();
        $this->assertTrue(Hash::check('password123', User::where('email', 'ayu@example.com')->firstOrFail()->password));
    }

    public function test_registration_rejects_unconfirmed_password(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Ayu Pratama',
            'email' => 'ayu@example.com',
            'password' => 'password123',
            'password_confirmation' => 'different123',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseMissing('users', ['email' => 'ayu@example.com']);
        $this->assertGuest();
    }

    public function test_valid_credentials_authenticate_the_user(): void
    {
        $user = User::factory()->create([
            'email' => 'ayu@example.com',
            'password' => 'password123',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'ayu@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirectToRoute('pelanggan.index');
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_do_not_authenticate_the_user(): void
    {
        User::factory()->create([
            'email' => 'ayu@example.com',
            'password' => 'password123',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'ayu@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_logout_ends_the_authenticated_session(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirectToRoute('login');
        $this->assertGuest();
    }
}
