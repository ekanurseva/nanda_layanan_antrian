<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'laporan_id';
    public $timestamps = false;

    protected $fillable = ['antrian_id', 'total', 'periode', 'generated_at'];

    public function antrian()
    {
        return $this->belongsTo(Antrian::class, 'antrian_id', 'antrian_id');
    }
}
