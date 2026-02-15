<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pengembalian extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'pengembalian';
    protected $primaryKey = 'Pengembalian_Id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'Pengembalian_Id',
        'Peminjaman_Id',
        'Tanggal_Dikembalikan',
        'Kondisi_Kembali',
        'Denda',
    ];

    /**
     * Specify the column name for the UUID.
     */
    public function uniqueIds(): array
    {
        return ['Pengembalian_Id'];
    }

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'Peminjaman_Id', 'Peminjaman_Id');
    }
}
