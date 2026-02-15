<?php

namespace Database\Seeders;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PengembalianSeeder extends Seeder
{
    public function run(): void
    {
        // Get peminjaman wit status 2 (Kembali)
        $peminjamanKembali = Peminjaman::where('Status', 2)->get();

        foreach ($peminjamanKembali as $pinjam) {
            Pengembalian::create([
                'Pengembalian_Id' => (string) Str::uuid(),
                'Peminjaman_Id' => $pinjam->Peminjaman_Id,
                'Tanggal_Dikembalikan' => $pinjam->Tanggal_Kembali, // Assume returned on due date
                'Kondisi_Kembali' => 100,
                'Denda' => 0,
            ]);
        }
    }
}
