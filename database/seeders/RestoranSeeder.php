<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Restoran;

class RestoranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Restoran::create([
            'nama' => 'Restoran Padang Sederhana',
            'email' => 'padang@example.com',
            'alamat' => 'Jl. Sudirman No. 123',
            'no_telp' => '081234567890'
        ]);

        Restoran::create([
            'nama' => 'Ayam Bakar Pak D',
            'email' => 'ayam@example.com',
            'alamat' => 'Jl. Merdeka No. 45',
            'no_telp' => '082233445566'
        ]);
    }
}
