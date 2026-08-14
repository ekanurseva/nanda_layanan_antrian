<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Berkas extends Model
{
    protected $table = 'berkas';

    protected $primaryKey = 'berkas_id';

    public $timestamps = false;

    protected $fillable = [
        'antrian_id',
        'nama_berkas',
        'catatan_admin',
        'status',
        'tanggal',
    ];

    /**
     * Relasi berkas dengan antrian.
     */
    public function antrian(): BelongsTo
    {
        return $this->belongsTo(
            Antrian::class,
            'antrian_id',
            'antrian_id'
        );
    }
}