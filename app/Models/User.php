<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasUuids;

    protected $table = 'users';
    protected $primaryKey = 'User_Id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'User_Id',
        'Nama',
        'Username',
        'Jenis_Kelamin',
        'Password',
        'Role',
        'Status',
    ];

    protected $hidden = [
        'Password',
        'remember_token',
    ];

    /**
     * Get the unique identifier for the user.
     */
    public function getAuthIdentifierName()
    {
        return 'User_Id';
    }

    /**
     * Specify the column name for the UUID.
     */
    public function uniqueIds(): array
    {
        return ['User_Id'];
    }

    /**
     * Laravel auth pakai kolom Password (huruf besar)
     */
    public function getAuthPassword()
    {
        return $this->Password;
    }

    /**
     * Relasi token
     */
    public function tokens()
    {
        return $this->hasMany(UserToken::class, 'user_id', 'User_Id');
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'User_Id', 'User_Id');
    }

    public function logAktifitas()
    {
        return $this->hasMany(LogAktifitas::class, 'User_Id', 'User_Id');
    }
}
