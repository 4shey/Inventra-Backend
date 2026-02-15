<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kategori extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'kategori';
    protected $primaryKey = 'Kategori_Id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'Kategori_Id',
        'Nama_Kategori',
        'Keterangan',
    ];

    /**
     * Specify the column name for the UUID.
     */
    public function uniqueIds(): array
    {
        return ['Kategori_Id'];
    }

    public function alat()
    {
        return $this->hasMany(Alat::class, 'Kategori_Id', 'Kategori_Id');
    }
}
