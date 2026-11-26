<?php

namespace Database\Seeders;

use App\Models\Lapangan;
use Illuminate\Database\Seeder;

class LapanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['nama_lapangan' => 'Lapangan Futsal A', 'jenis_permukaan' => 'Interlock', 'ukuran' => '25 x 15 m', 'status_lapangan' => 'Baik'],
            ['nama_lapangan' => 'Lapangan Badminton 1', 'jenis_permukaan' => 'Vinyl', 'ukuran' => '13.4 x 6.1 m', 'status_lapangan' => 'Baik'],
            ['nama_lapangan' => 'Lapangan Basket Utama', 'jenis_permukaan' => 'Acrylic', 'ukuran' => '28 x 15 m', 'status_lapangan' => 'Perbaikan'],
        ] as $data) {
            Lapangan::updateOrCreate(['nama_lapangan' => $data['nama_lapangan']], $data);
        }
    }
}
