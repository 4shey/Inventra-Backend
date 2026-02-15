<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DetailPeminjaman extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'detail_peminjaman';
    protected $primaryKey = 'Detail_Id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Detail_Id',
        'Peminjaman_Id',
        'Alat_Id',
        'Jumlah',
    ];

    /**
     * Specify the column name for the UUID.
     */
    public function uniqueIds(): array
    {
        return ['Detail_Id'];
    }

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'Peminjaman_Id', 'Peminjaman_Id');
    }

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'Alat_Id', 'Alat_Id');
    }
}
