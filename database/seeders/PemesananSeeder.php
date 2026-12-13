<?php

namespace Database\Seeders;

use App\Models\AlatOlahraga;
use App\Models\Lapangan;
use App\Models\Pelanggan;
use App\Models\Pelatih;
use App\Models\Pemesanan;
use Illuminate\Database\Seeder;

class PemesananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pelanggan = Pelanggan::where('status', 'Aktif')->first();
        $lapangan = Lapangan::where('status_lapangan', 'Baik')->first();
        $pelatih = Pelatih::where('status_lisensi', 'Aktif')->first();
        $alat = AlatOlahraga::where('kondisi', 'Baik')->first();

        if (! $pelanggan || ! $lapangan) {
            return;
        }

        $biayaLapangan = 2 * (int) config('sportcenter.tarif_lapangan_per_jam');
        $biayaPelatih = $pelatih ? 2 * (int) config('sportcenter.tarif_pelatih_per_jam') : 0;
        $subtotalAlat = $alat ? (int) $alat->tarif_sewa : 0;

        $pemesanan = Pemesanan::updateOrCreate(
            [
                'pelanggan_id' => $pelanggan->id,
                'id_lapangan' => $lapangan->id_lapangan,
                'tanggal' => now()->addDay()->toDateString(),
                'jam_mulai' => '09:00:00',
            ],
            [
                'pelatih_id' => $pelatih?->id,
                'jam_selesai' => '11:00:00',
                'status' => 'Dikonfirmasi',
                'biaya_lapangan' => $biayaLapangan,
                'biaya_pelatih' => $biayaPelatih,
                'total_biaya' => $biayaLapangan + $biayaPelatih + $subtotalAlat,
                'catatan' => 'Contoh pemesanan awal dari seeder.',
            ],
        );

        if ($alat) {
            $pemesanan->alat()->syncWithoutDetaching([
                $alat->id => [
                    'jumlah' => 1,
                    'tarif_saat_sewa' => $alat->tarif_sewa,
                    'subtotal' => $subtotalAlat,
                ],
            ]);
        }
    }
}
