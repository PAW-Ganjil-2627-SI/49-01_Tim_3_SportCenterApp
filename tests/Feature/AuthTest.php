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

    public function test_login_page_is_available_and_public_register_is_disabled(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Sport Center')
            ->assertSee('Masuk ke akun');

        $this->get('/register')->assertNotFound();
        $this->get('/api/pelanggan')->assertNotFound();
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

    public function test_all_module_routes_require_authentication(): void
    {
        foreach (['lapangan.index', 'alat.index', 'pelatih.index', 'pelanggan.index', 'pemesanan.index'] as $routeName) {
            $this->get(route($routeName))->assertRedirect(route('login'));
        }
    }

    public function test_authenticated_user_can_view_all_modules_with_unified_navigation(): void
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
            ->assertSee('Modul Lapangan')
            ->assertSee('Lapangan Utama')
            ->assertSee('Alat Olahraga')
            ->assertSee('Pelatih')
            ->assertSee('Pelanggan')
            ->assertSee('Pemesanan')
            ->assertSee('data-theme-toggle');

        $this->get(route('lapangan.create'))->assertOk();
        $this->get(route('lapangan.edit', $lapangan->id_lapangan))->assertOk()->assertSee('Lapangan Utama');
        $this->get(route('alat.index'))->assertOk()->assertSee('Modul Alat Olahraga');
        $this->get(route('pelatih.index'))->assertOk()->assertSee('Modul Pelatih');
        $this->get(route('pelanggan.index'))->assertOk()->assertSee('Modul Pelanggan');
        $this->get(route('pemesanan.index'))->assertOk()->assertSee('Modul Pemesanan');
    }
}
