<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengaduan extends Model
{
    protected $table = 'pengaduan';

    protected $primaryKey = 'pengaduan_id';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'judul',
        'isi',
    ];

    /**
     * Relasi pengaduan dengan user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'user_id'
        );
    }
}