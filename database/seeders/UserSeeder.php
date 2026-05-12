<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sisurat.desa',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'jabatan' => 'Administrator Sistem',
        ]);

        User::create([
            'name' => 'Kepala Desa',
            'email' => 'kepdes@sisurat.desa',
            'password' => Hash::make('kepdes123'),
            'role' => 'kepala_desa',
            'jabatan' => 'Kepala Desa',
        ]);
    }
}
