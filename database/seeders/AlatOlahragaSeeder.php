<?php

namespace Database\Seeders;

use App\Models\AlatOlahraga;
use Illuminate\Database\Seeder;

class AlatOlahragaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['kode_alat' => 'BL-001', 'nama_alat' => 'Bola Futsal', 'jenis_alat' => 'Bola', 'kondisi' => 'Baik', 'tarif_sewa' => 20000],
            ['kode_alat' => 'RK-001', 'nama_alat' => 'Raket Badminton', 'jenis_alat' => 'Raket', 'kondisi' => 'Baik', 'tarif_sewa' => 15000],
            ['kode_alat' => 'BK-001', 'nama_alat' => 'Bola Basket', 'jenis_alat' => 'Bola', 'kondisi' => 'Perlu Perbaikan', 'tarif_sewa' => 25000],
        ] as $data) {
            AlatOlahraga::updateOrCreate(['kode_alat' => $data['kode_alat']], $data);
        }
    }
}
