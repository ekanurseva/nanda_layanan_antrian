<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Berkas;
use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    use HasFactory;

    protected $table = 'antrian';
    protected $primaryKey = 'antrian_id';
    public $incrementing = true;

    protected $fillable = [
        'user_id',
        'layanan_id',
        'no_antrian',
        'status',
        'tanggal',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id', 'layanan_id');
    }

    public function laporan()
    {
        return $this->hasOne(Laporan::class, 'antrian_id', 'antrian_id');
    }

    public function berkas()
    {
        return $this->hasMany(Berkas::class, 'antrian_id', 'antrian_id');
    }

}
