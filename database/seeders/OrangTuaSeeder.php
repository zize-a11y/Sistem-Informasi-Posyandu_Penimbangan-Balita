<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OrangTua;

class OrangTuaSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 30; $i++) {
            OrangTua::create([
                'nama' => 'Orang Tua ' . $i,
                'pekerjaan' => 'Pekerjaan ' . ($i % 5 + 1),
                'pendidikan' => 'SMA',
                'alamat' => 'Alamat ke-' . $i,
                'ket' => 'Aktif',
            ]);
        }
    }
}