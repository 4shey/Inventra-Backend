<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'Nama' => 'Admin Sistem',
                'Username' => 'admin',
                'Email' => 'email@test',
                'Jenis_Kelamin' => 'Laki-laki',
                'Password' => 'password',
                'Role' => 'Admin',
                'Status' => 'Aktif',
            ],
            [
                'Nama' => 'Petugas Inventaris',
                'Username' => 'petugas',
                'Email' => 'email@test',
                'Jenis_Kelamin' => 'Laki-laki',
                'Password' => 'password',
                'Role' => 'Petugas',
                'Status' => 'Aktif',
            ],
            [
                'Nama' => 'Peminjam Satu',
                'Username' => 'peminjam1',
                'Email' => 'email@test',
                'Jenis_Kelamin' => 'Laki-laki',
                'Password' => 'password',
                'Role' => 'Peminjam',
                'Status' => 'Aktif',
            ],
             [
                'Nama' => 'Peminjam Dua',
                'Username' => 'peminjam2',
                'Email' => 'email@test',
                'Jenis_Kelamin' => 'Laki-laki',
                'Password' => 'password',
                'Role' => 'Peminjam',
                'Status' => 'Aktif',
            ],
        ];

        foreach ($users as $userData) {
            User::create([
                'User_Id' => (string) Str::uuid(),
                'Nama' => $userData['Nama'],
                'Username' => $userData['Username'],
                'Email' => $userData['Email'],
                'Jenis_Kelamin' => $userData['Jenis_Kelamin'],
                'Password' => Hash::make($userData['Password']),
                'Role' => $userData['Role'],
                'Status' => $userData['Status'],
                'Created_at' => now(),
            ]);
        }
    }
}
