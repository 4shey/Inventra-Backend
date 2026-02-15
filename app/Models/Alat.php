<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Alat extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'alat';
    protected $primaryKey = 'Alat_Id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'Alat_Id',
        'Kategori_Id',
        'Nama_Alat',
        'Stok',
        'Kondisi',
        'Status',
    ];

    /**
     * Specify the column name for the UUID.
     */
    public function uniqueIds(): array
    {
        return ['Alat_Id'];
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'Kategori_Id', 'Kategori_Id');
    }

    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class, 'Alat_Id', 'Alat_Id');
    }
}
