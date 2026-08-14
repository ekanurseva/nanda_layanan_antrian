<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'nama_lengkap',
        'nik',
        'alamat',
        'no_hp',
        'email',
        'username',
        'password',
        'role',
    ];


    protected $hidden = ['password'];

    public function antrian()
    {
        return $this->hasMany(Antrian::class, 'user_id', 'user_id');
    }

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class, 'user_id', 'user_id');
    }
}
