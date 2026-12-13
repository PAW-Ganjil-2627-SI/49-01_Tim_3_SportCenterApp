<?php

namespace Database\Seeders;

use App\Models\Pelatih;
use Illuminate\Database\Seeder;

class PelatihSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['nama_pelatih' => 'Rendra Wijaya', 'nomor_lisensi' => 'LIC-FUT-001', 'status_lisensi' => 'Aktif'],
            ['nama_pelatih' => 'Maya Kusuma', 'nomor_lisensi' => 'LIC-BDM-002', 'status_lisensi' => 'Aktif'],
            ['nama_pelatih' => 'Dimas Saputra', 'nomor_lisensi' => 'LIC-BSK-003', 'status_lisensi' => 'Expired'],
        ] as $data) {
            Pelatih::updateOrCreate(['nomor_lisensi' => $data['nomor_lisensi']], $data);
        }
    }
}
