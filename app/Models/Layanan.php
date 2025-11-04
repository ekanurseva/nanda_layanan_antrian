<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $table = 'layanan';
    protected $primaryKey = 'layanan_id';

    protected $fillable = [
        'nama_layanan',
        'deskripsi',
    ];

    public function antrian()
    {
        return $this->hasMany(Antrian::class, 'layanan_id', 'layanan_id');
    }
}
