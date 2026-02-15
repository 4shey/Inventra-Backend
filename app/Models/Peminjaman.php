<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Peminjaman extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'peminjaman';
    protected $primaryKey = 'Peminjaman_Id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'Peminjaman_Id',
        'User_Id',
        'Petugas_Id',
        'Tanggal_Pinjam',
        'Tanggal_Kembali',
        'Status',
    ];

    /**
     * Specify the column name for the UUID.
     */
    public function uniqueIds(): array
    {
        return ['Peminjaman_Id'];
    }

    protected static function booted()
    {

        static::updated(function ($model) {
            // Check if Status changed
            if ($model->isDirty('Status')) {
                $newStatus = $model->Status;
                $oldStatus = $model->getOriginal('Status');

                // Case: Pending (0) -> Approved (1)
                if ($oldStatus == 0 && $newStatus == 1) {
                    foreach ($model->detail_peminjaman as $detail) {
                        $alat = $detail->alat;
                        if ($alat) {
                            $alat->decrement('Stok', $detail->Jumlah);
                        }
                    }
                }

                // Case: Approved (1) -> Returned (2)
                if ($oldStatus == 1 && $newStatus == 2) {
                    foreach ($model->detail_peminjaman as $detail) {
                        $alat = $detail->alat;
                        if ($alat) {
                            $alat->increment('Stok', $detail->Jumlah);
                        }
                    }
                }
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'User_Id', 'User_Id');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'Petugas_Id', 'User_Id');
    }

    public function detail_peminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class, 'Peminjaman_Id', 'Peminjaman_Id');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'Peminjaman_Id', 'Peminjaman_Id');
    }
}
