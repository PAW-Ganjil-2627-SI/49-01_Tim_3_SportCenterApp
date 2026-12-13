<?php

namespace Tests\Feature;

use App\Models\Lapangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_root_redirects_authenticated_users_to_lapangan(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertRedirect(route('lapangan.index'));
    }

    public function test_auth_pages_are_available_to_guests(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke akun');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Buat akun');
    }

    public function test_register_creates_and_authenticates_user(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Alya Venue',
            'email' => 'alya@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('email', 'alya@example.com')->firstOrFail();

        $response->assertRedirect(route('lapangan.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', ['name' => 'Alya Venue', 'email' => 'alya@example.com']);
        $this->assertNotSame('password123', $user->password);
    }

    public function test_register_requires_unique_email_and_confirmed_eight_character_password(): void
    {
        User::factory()->create(['email' => 'alya@example.com']);

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Alya Venue',
                'email' => 'alya@example.com',
                'password' => 'short',
                'password_confirmation' => 'different',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_login_authenticates_with_valid_credentials_and_remember_option(): void
    {
        $user = User::factory()->create(['password' => 'password123']);

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password123',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('lapangan.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->remember_token);
    }

    public function test_invalid_login_returns_to_form_with_error(): void
    {
        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'missing@example.com',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_invalidates_authentication(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_lapangan_routes_require_authentication(): void
    {
        $this->get(route('lapangan.index'))
            ->assertRedirect(route('login'));

        $this->get(route('lapangan.create'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_light_mode_crud_pages(): void
    {
        $user = User::factory()->create();
        $lapangan = Lapangan::create([
            'nama_lapangan' => 'Lapangan Utama',
            'jenis_permukaan' => 'Rumput sintetis',
            'ukuran' => '25 x 15 meter',
            'status_lapangan' => 'Baik',
        ]);

        $this->actingAs($user)
            ->get(route('lapangan.index'))
            ->assertOk()
            ->assertSee('Daftar Lapangan')
            ->assertSee('Tambah Lapangan')
            ->assertSee('bg-slate-100')
            ->assertSee('Total lapangan')
            ->assertSee('Kondisi baik')
            ->assertSee('data-status-card')
            ->assertSee('data-theme-toggle')
            ->assertSee('dark:bg-gray-950')
            ->assertSee('Lapangan Utama');

        $this->get(route('lapangan.create'))
            ->assertOk()
            ->assertSee('Simpan Data')
            ->assertSee('Batal')
            ->assertSee('data-theme-toggle')
            ->assertSee('dark:bg-gray-950');

        $this->get(route('lapangan.edit', $lapangan->id_lapangan))
            ->assertOk()
            ->assertSee('Simpan Perubahan')
            ->assertSee('data-theme-toggle')
            ->assertSee('dark:bg-gray-950')
            ->assertSee('Lapangan Utama');
    }
}
