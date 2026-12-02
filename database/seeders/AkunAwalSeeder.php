<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AkunAwalSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['Super Admin', 'admin@sekolah.test', 'super_admin'],
            ['Resepsionis', 'resepsionis@sekolah.test', 'resepsionis'],
            ['Satpam', 'satpam@sekolah.test', 'satpam'],
        ];

        foreach ($akun as [$nama, $email, $role]) {
            User::forceCreate([
                'name' => $nama,
                'email' => $email,
                'role' => $role,
                'password' => Hash::make('password'), // GANTI setelah login pertama
            ]);
        }
    }
}
