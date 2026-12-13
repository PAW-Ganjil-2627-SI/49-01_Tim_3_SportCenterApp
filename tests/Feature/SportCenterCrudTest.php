<?php

namespace Tests\Feature;

use App\Models\AlatOlahraga;
use App\Models\Lapangan;
use App\Models\Pelanggan;
use App\Models\Pelatih;
use App\Models\Pemesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SportCenterCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->admin = User::factory()->create();
    }

    public function test_lapangan_crud(): void
    {
        $this->actingAs($this->admin)
            ->post(route('lapangan.store'), [
                'nama_lapangan' => 'Lapangan Tenis A',
                'jenis_permukaan' => 'Hard Court',
                'ukuran' => '23.7 x 10.9 m',
                'status_lapangan' => 'Baik',
            ])
            ->assertRedirect(route('lapangan.index'));

        $lapangan = Lapangan::firstOrFail();
        $this->assertSame('Lapangan Tenis A', $lapangan->nama_lapangan);

        $this->put(route('lapangan.update', $lapangan), [
            'nama_lapangan' => 'Lapangan Tenis Utama',
            'jenis_permukaan' => 'Clay',
            'ukuran' => '23.7 x 10.9 m',
            'status_lapangan' => 'Perbaikan',
        ])->assertRedirect(route('lapangan.index'));

        $this->assertDatabaseHas('lapangan', ['id_lapangan' => $lapangan->id_lapangan, 'status_lapangan' => 'Perbaikan']);

        $this->delete(route('lapangan.destroy', $lapangan))->assertRedirect(route('lapangan.index'));
        $this->assertDatabaseCount('lapangan', 0);
    }

    public function test_alat_olahraga_crud(): void
    {
        $this->actingAs($this->admin)
            ->post(route('alat.store'), [
                'kode_alat' => 'TN-001',
                'nama_alat' => 'Raket Tenis',
                'jenis_alat' => 'Raket',
                'kondisi' => 'Baik',
                'tarif_sewa' => 30000,
            ])
            ->assertRedirect(route('alat.index'));

        $alat = AlatOlahraga::firstOrFail();

        $this->put(route('alat.update', $alat), [
            'kode_alat' => 'TN-001',
            'nama_alat' => 'Raket Tenis Pro',
            'jenis_alat' => 'Raket',
            'kondisi' => 'Perlu Perbaikan',
            'tarif_sewa' => 35000,
        ])->assertRedirect(route('alat.index'));

        $this->assertDatabaseHas('alat_olahraga', ['id' => $alat->id, 'nama_alat' => 'Raket Tenis Pro', 'tarif_sewa' => 35000]);

        $this->delete(route('alat.destroy', $alat))->assertRedirect(route('alat.index'));
        $this->assertDatabaseCount('alat_olahraga', 0);
    }

    public function test_pelatih_crud(): void
    {
        $this->actingAs($this->admin)
            ->post(route('pelatih.store'), [
                'nama_pelatih' => 'Coach Arif',
                'nomor_lisensi' => 'LIC-TEN-010',
                'status_lisensi' => 'Aktif',
            ])
            ->assertRedirect(route('pelatih.index'));

        $pelatih = Pelatih::firstOrFail();

        $this->put(route('pelatih.update', $pelatih), [
            'nama_pelatih' => 'Coach Arif Rahman',
            'nomor_lisensi' => 'LIC-TEN-010',
            'status_lisensi' => 'Expired',
        ])->assertRedirect(route('pelatih.index'));

        $this->assertDatabaseHas('pelatihs', ['id' => $pelatih->id, 'status_lisensi' => 'Expired']);

        $this->delete(route('pelatih.destroy', $pelatih))->assertRedirect(route('pelatih.index'));
        $this->assertDatabaseCount('pelatihs', 0);
    }

    public function test_pelanggan_crud_show_and_toggle_status(): void
    {
        $this->actingAs($this->admin)
            ->post(route('pelanggan.store'), [
                'nama' => 'Rina Kartika',
                'telepon' => '081234560000',
                'email' => 'rina@example.test',
                'level_member' => 'VIP',
            ])
            ->assertRedirect(route('pelanggan.index'));

        $pelanggan = Pelanggan::firstOrFail();

        $this->get(route('pelanggan.show', $pelanggan))
            ->assertOk()
            ->assertSee('Rina Kartika');

        $this->patch(route('pelanggan.toggleStatus', $pelanggan))
            ->assertRedirect(route('pelanggan.index'));
        $this->assertSame('Tidak Aktif', $pelanggan->fresh()->status);

        $this->delete(route('pelanggan.destroy', $pelanggan))
            ->assertRedirect(route('pelanggan.index'));
        $this->assertDatabaseCount('pelanggan', 0);
    }

    public function test_pemesanan_calculates_total_detects_conflicts_and_protects_relations(): void
    {
        $pelanggan = Pelanggan::create([
            'nama' => 'Budi Santoso',
            'telepon' => '081234567890',
            'email' => 'budi@example.test',
            'level_member' => 'Gold',
            'status' => 'Aktif',
        ]);
        $lapangan1 = Lapangan::create([
            'nama_lapangan' => 'Lapangan Futsal 1',
            'jenis_permukaan' => 'Interlock',
            'ukuran' => '25 x 15 m',
            'status_lapangan' => 'Baik',
        ]);
        $lapangan2 = Lapangan::create([
            'nama_lapangan' => 'Lapangan Futsal 2',
            'jenis_permukaan' => 'Interlock',
            'ukuran' => '25 x 15 m',
            'status_lapangan' => 'Baik',
        ]);
        $pelatih = Pelatih::create([
            'nama_pelatih' => 'Coach Rendra',
            'nomor_lisensi' => 'LIC-001',
            'status_lisensi' => 'Aktif',
        ]);
        $alat = AlatOlahraga::create([
            'kode_alat' => 'BL-001',
            'nama_alat' => 'Bola Futsal',
            'jenis_alat' => 'Bola',
            'kondisi' => 'Baik',
            'tarif_sewa' => 20000,
        ]);

        $tanggal = now()->addDays(2)->toDateString();

        // 2 jam lapangan (200.000) + 2 jam pelatih (100.000) + 2 bola (40.000) = 340.000
        $this->actingAs($this->admin)
            ->post(route('pemesanan.store'), [
                'pelanggan_id' => $pelanggan->id,
                'id_lapangan' => $lapangan1->id_lapangan,
                'pelatih_id' => $pelatih->id,
                'tanggal' => $tanggal,
                'jam_mulai' => '08:00',
                'jam_selesai' => '10:00',
                'status' => 'Dikonfirmasi',
                'alat' => [$alat->id => 2],
            ])
            ->assertRedirect(route('pemesanan.index'));

        $pemesanan = Pemesanan::firstOrFail();
        $this->assertEquals(340000, (float) $pemesanan->total_biaya);

        $this->get(route('pemesanan.show', $pemesanan))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Bola Futsal');

        // Bentrok lapangan di jam yang tumpang tindih harus ditolak
        $this->post(route('pemesanan.store'), [
            'pelanggan_id' => $pelanggan->id,
            'id_lapangan' => $lapangan1->id_lapangan,
            'tanggal' => $tanggal,
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'status' => 'Menunggu',
        ])->assertSessionHasErrors('jam_mulai');

        // Bentrok pelatih di lapangan berbeda pada jam yang sama harus ditolak
        $this->post(route('pemesanan.store'), [
            'pelanggan_id' => $pelanggan->id,
            'id_lapangan' => $lapangan2->id_lapangan,
            'pelatih_id' => $pelatih->id,
            'tanggal' => $tanggal,
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'status' => 'Menunggu',
        ])->assertSessionHasErrors('pelatih_id');

        // Jam berurutan (10:00-12:00 setelah 08:00-10:00) harus diizinkan (tidak bentrok)
        $this->post(route('pemesanan.store'), [
            'pelanggan_id' => $pelanggan->id,
            'id_lapangan' => $lapangan1->id_lapangan,
            'tanggal' => $tanggal,
            'jam_mulai' => '10:00',
            'jam_selesai' => '12:00',
            'status' => 'Menunggu',
        ])->assertRedirect(route('pemesanan.index'));

        $this->assertDatabaseCount('pemesanan', 2);

        // Relasi yang masih dipakai pemesanan tidak boleh dihapus
        $this->delete(route('lapangan.destroy', $lapangan1))->assertSessionHas('error');
        $this->delete(route('pelanggan.destroy', $pelanggan))->assertSessionHas('error');
        $this->delete(route('pelatih.destroy', $pelatih))->assertSessionHas('error');
        $this->delete(route('alat.destroy', $alat))->assertSessionHas('error');

        // Update status pemesanan
        $this->put(route('pemesanan.update', $pemesanan), [
            'status' => 'Selesai',
            'catatan' => 'Pembayaran lunas',
        ])->assertRedirect(route('pemesanan.index'));

        $this->assertDatabaseHas('pemesanan', ['id' => $pemesanan->id, 'status' => 'Selesai']);
    }
}
