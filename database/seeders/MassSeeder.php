<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Pengembalian;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class MassSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');

        // Clean tables
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('users')->truncate();
        DB::table('kategori')->truncate();
        DB::table('alat')->truncate();
        DB::table('peminjaman')->truncate();
        DB::table('detail_peminjaman')->truncate();
        DB::table('pengembalian')->truncate();
        DB::table('user_tokens')->truncate();
        DB::table('log_aktifitas')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Create standard roles
        $admin = User::create([
            'User_Id' => (string) Str::uuid(),
            'Nama' => 'Admin Sistem',
            'Username' => 'admin',
            'Jenis_Kelamin' => 'Laki-laki',
            'Password' => Hash::make('password'),
            'Role' => 'Admin',
            'Status' => 'Aktif',
        ]);

        $petugas = User::create([
            'User_Id' => (string) Str::uuid(),
            'Nama' => 'Petugas Inventaris',
            'Username' => 'petugas',
            'Jenis_Kelamin' => 'Laki-laki',
            'Password' => Hash::make('password'),
            'Role' => 'Petugas',
            'Status' => 'Aktif',
        ]);

        // Create predictable peminjam
        $peminjam1 = User::create([
            'User_Id' => (string) Str::uuid(),
            'Nama' => 'Peminjam Satu',
            'Username' => 'peminjam1',
            'Jenis_Kelamin' => 'Laki-laki',
            'Password' => Hash::make('password'),
            'Role' => 'Peminjam',
            'Status' => 'Aktif',
        ]);

        // 1. Create more Peminjam
        $userIds = [$peminjam1->User_Id];
        for ($i = 0; $i < 49; $i++) {
            $user = User::create([
                'User_Id' => (string) Str::uuid(),
                'Nama' => $faker->name,
                'Username' => $faker->unique()->userName,
                'Jenis_Kelamin' => 'Laki-laki',
                'Password' => Hash::make('password'),
                'Role' => 'Peminjam',
                'Status' => 'Aktif',
            ]);
            $userIds[] = $user->User_Id;
        }

        // 2. Create Categories
        $kategori = [
            ['Nama' => 'Elektronik', 'Desc' => 'Alat-alat elektronik'],
            ['Nama' => 'Furniture', 'Desc' => 'Meja, Kursi, dll'],
            ['Nama' => 'Kendaraan', 'Desc' => 'Mobil, Motor'],
            ['Nama' => 'ATK', 'Desc' => 'Alat Tulis Kantor'],
        ];
        $catIds = [];
        foreach ($kategori as $c) {
            $cat = \App\Models\Kategori::create([
                'Kategori_Id' => (string) Str::uuid(),
                'Nama_Kategori' => $c['Nama'],
                'Keterangan' => $c['Desc'],
            ]);
            $catIds[] = $cat->Kategori_Id;
        }

        // 3. Create Items (Alat)
        $alatNames = ['Laptop', 'LCD Projector', 'Kamera', 'Meja', 'Kursi', 'Motor', 'Mobil', 'Printer', 'Scanner', 'Speaker'];
        $itemIds = [];
        foreach ($alatNames as $a) {
            $item = Alat::create([
                'Alat_Id' => (string) Str::uuid(),
                'Kategori_Id' => $faker->randomElement($catIds),
                'Nama_Alat' => $a . ' ' . $faker->word,
                'Stok' => (string)$faker->numberBetween(5, 50),
                'Kondisi' => $faker->numberBetween(50, 100),
                'Status' => 1,
            ]);
            $itemIds[] = $item->Alat_Id;
        }

        $adminId = $petugas->User_Id;
        for ($i = 0; $i < 10; $i++) {
            $status = $faker->randomElement([0, 1, 2, 3]);
            $datePinjam = $faker->dateTimeBetween('first day of January this year', 'now');
            $dateKembali = (clone $datePinjam)->modify('+3 days');

            $peminjaman = Peminjaman::create([
                'Peminjaman_Id' => (string) Str::uuid(),
                'User_Id' => $faker->randomElement($userIds),
                'Petugas_Id' => $status == 0 ? null : $adminId,
                'Tanggal_Pinjam' => $datePinjam,
                'Tanggal_Kembali' => $dateKembali,
                'Status' => $status,
            ]);

            DetailPeminjaman::create([
                'Detail_Id' => (string) Str::uuid(),
                'Peminjaman_Id' => $peminjaman->Peminjaman_Id,
                'Alat_Id' => $faker->randomElement($itemIds),
                'Jumlah' => 1
            ]);

            if ($status == 2) {
                Pengembalian::create([
                    'Pengembalian_Id' => (string) Str::uuid(),
                    'Peminjaman_Id' => $peminjaman->Peminjaman_Id,
                    'Tanggal_Dikembalikan' => $dateKembali,
                    'Kondisi_Kembali' => $faker->numberBetween(60, 100),
                    'Denda' => 0
                ]);
            }
        }
    }
}
