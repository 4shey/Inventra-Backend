<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DetailPeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        $peminjaman = Peminjaman::all();
        $alat = Alat::all();

        if ($peminjaman->isEmpty() || $alat->isEmpty()) {
            return;
        }

        foreach ($peminjaman as $pinjam) {
            DetailPeminjaman::create([
                'Detail_Id' => (string) Str::uuid(),
                'Peminjaman_Id' => $pinjam->Peminjaman_Id,
                'Alat_Id' => $alat->random()->Alat_Id,
                'Jumlah' => '1',
            ]);
        }
    }
}
