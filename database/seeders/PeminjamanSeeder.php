<?php

namespace Database\Seeders;

use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        $peminjamUsers = User::where('Role', 'Peminjam')->get();
        $petugasUsers = User::where('Role', 'Petugas')->get();

        if ($peminjamUsers->isEmpty() || $petugasUsers->isEmpty()) {
            return;
        }

        $faker = \Faker\Factory::create();
        $data = [];

        // Generate data for the last 6 months
        for ($i = 0; $i < 50; $i++) {
            $peminjam = $peminjamUsers->random();
            $petugas = $petugasUsers->random();
            
            // Random date in last 6 months
            $tanggalPinjam = Carbon::now()->subDays(rand(0, 180));
            $tanggalKembali = (clone $tanggalPinjam)->addDays(rand(1, 7));

            // Random Status: 0=Pending, 1=Active, 2=Returned, 3=Rejected
            // We want mostly Returned (2) and Active (1) for charts logic
            $status = rand(0, 10) < 2 ? 0 : (rand(0, 10) < 4 ? 1 : 2); 

            $data[] = [
                'Peminjaman_Id' => (string) Str::uuid(),
                'User_Id' => $peminjam->User_Id,
                'Petugas_Id' => $status === 0 ? null : $petugas->User_Id, // Pending usually has no Petugas yet
                'Tanggal_Pinjam' => $tanggalPinjam->toDateString(),
                'Tanggal_Kembali' => $tanggalKembali->toDateString(),
                'Status' => $status,
            ];
        }

        foreach ($data as $item) {
            Peminjaman::create($item);
        }
    }
}
