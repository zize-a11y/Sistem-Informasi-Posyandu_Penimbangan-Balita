<?php

namespace Database\Seeders;

use App\Models\Balita;
use App\Models\OrangTua;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class AllSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create('id_ID');

       
        User::create([
            'name' => 'Admin Posyandu',
            'email' => 'admin@posyandu.com',
            'password' => Hash::make('passwordadmin'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Petugas Posyandu',
            'email' => 'petugas@posyandu.com',
            'password' => Hash::make('passwordpetugas'),
            'role' => 'petugas'
        ]);

        User::create([
            'name' => 'Orang Tua Balita',
            'email' => 'ortu@posyandu.com',
            'password' => Hash::make('passwordortu'),
            'role' => 'orang_tua'
        ]);
    }
}