<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['nama' => 'Budi Santoso', 'telepon' => '081234567890', 'email' => 'budi@example.test', 'level_member' => 'Gold', 'status' => 'Aktif'],
            ['nama' => 'Siti Rahma', 'telepon' => '081234567891', 'email' => 'siti@example.test', 'level_member' => 'Basic', 'status' => 'Aktif'],
            ['nama' => 'Andi Pratama', 'telepon' => '081234567892', 'email' => 'andi@example.test', 'level_member' => 'VIP', 'status' => 'Tidak Aktif'],
        ] as $data) {
            Pelanggan::updateOrCreate(['email' => $data['email']], $data);
        }
    }
}
