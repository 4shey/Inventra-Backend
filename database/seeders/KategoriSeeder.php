<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            ['Nama_Kategori' => 'Elektronik', 'Keterangan' => 'Alat-alat elektronik'],
            ['Nama_Kategori' => 'Furniture', 'Keterangan' => 'Meja, Kursi, dll'],
            ['Nama_Kategori' => 'Kendaraan', 'Keterangan' => 'Mobil, Motor'],
            ['Nama_Kategori' => 'ATK', 'Keterangan' => 'Alat Tulis Kantor'],
        ];

        foreach ($kategori as $cat) {
            Kategori::create([
                'Kategori_Id' => (string) Str::uuid(),
                'Nama_Kategori' => $cat['Nama_Kategori'],
                'Keterangan' => $cat['Keterangan'],
            ]);
        }
    }
}
