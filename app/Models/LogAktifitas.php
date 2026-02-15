<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LogAktifitas extends Model
{
    use HasFactory;

    protected $table = 'log_aktifitas';
    protected $primaryKey = 'Log_Id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Log_Id',
        'User_Id',
        'Aktifitas',
        'Waktu',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->Log_Id)) {
                $model->Log_Id = (string) Str::uuid();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'User_Id', 'User_Id');
    }
}
