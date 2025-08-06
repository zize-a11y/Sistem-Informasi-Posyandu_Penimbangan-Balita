<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Balita;

class BalitaSeeder extends Seeder
{
    public function run(): void
    {
        // 15 balita laki-laki
        for ($i = 1; $i <= 15; $i++) {
            Balita::create([
                'nama_balita' => 'Balita Cowo ' . $i,
                'tpt_lahir' => 'Kota A',
                'tgl_lahir' => now()->subYears(rand(1, 4)),
                'orang_tua_id' => $i,
                'ket' => 'Sehat',
                'jenis_kelamin' => 'Laki-laki',
            ]);
        }

        // 15 balita perempuan
        for ($i = 16; $i <= 30; $i++) {
            Balita::create([
                'nama_balita' => 'Balita Cewe ' . ($i - 15),
                'tpt_lahir' => 'Kota B',
                'tgl_lahir' => now()->subYears(rand(1, 4)),
                'orang_tua_id' => $i,
                'ket' => 'Sehat',
                'jenis_kelamin' => 'Perempuan',
            ]);
        }
    }
}