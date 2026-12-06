<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'dokter@resep.test'],
            [
                'name' => 'Dr. Andi',
                'password' => Hash::make('Dokter123!'),
                'role' => 'dokter',
            ]
        );

        User::updateOrCreate(
            ['email' => 'farmasi@resep.test'],
            [
                'name' => 'Petugas Farmasi',
                'password' => Hash::make('Farmasi123!'),
                'role' => 'farmasi',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pasien@resep.test'],
            [
                'name' => 'Budi',
                'password' => Hash::make('Pasien123!'),
                'role' => 'pasien',
            ]
        );
    }
}
