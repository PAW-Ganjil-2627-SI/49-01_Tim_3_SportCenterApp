<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $user = User::firstOrNew([
            'email' => env('SEED_ADMIN_EMAIL', 'admin@sportcenter.test'),
        ]);

        $user->fill([
            'name' => env('SEED_ADMIN_NAME', 'Administrator'),
            'password' => Hash::make(env('SEED_ADMIN_PASSWORD', 'password')),
        ]);
        $user->email_verified_at ??= now();
        $user->save();

        $this->call([
            PelangganSeeder::class,
            LapanganSeeder::class,
            PelatihSeeder::class,
            AlatOlahragaSeeder::class,
            PemesananSeeder::class,
        ]);
    }
}
