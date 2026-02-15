<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AlatSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = Kategori::all();

        if ($kategori->isEmpty()) {
            return;
        }

        $kategoriElektronik = $kategori->firstWhere('Nama_Kategori', 'Elektronik') ?? $kategori->first();
        $kategoriFurniture = $kategori->firstWhere('Nama_Kategori', 'Furniture') ?? $kategori->last();

        $alat = [
            [
                'Kategori_Id' => $kategoriElektronik->Kategori_Id,
                'Nama_Alat' => 'Laptop Lenovo',
                'Stok' => '10',
                'Kondisi' => 100, // Persen
                'Status' => 1, // 1: Available
            ],
            [
                'Kategori_Id' => $kategoriElektronik->Kategori_Id,
                'Nama_Alat' => 'Proyektor Epson',
                'Stok' => '5',
                'Kondisi' => 90,
                'Status' => 1,
            ],
            [
                'Kategori_Id' => $kategoriFurniture->Kategori_Id,
                'Nama_Alat' => 'Kursi Lipat',
                'Stok' => '50',
                'Kondisi' => 80,
                'Status' => 1,
            ],
            [
                'Kategori_Id' => $kategoriFurniture->Kategori_Id,
                'Nama_Alat' => 'Meja Rapat',
                'Stok' => '5',
                'Kondisi' => 85,
                'Status' => 1,
            ],
        ];

        foreach ($alat as $item) {
            Alat::create(array_merge($item, ['Alat_Id' => (string) Str::uuid()]));
        }
    }
}
