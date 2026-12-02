<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QrAbsensi extends Model
{
    protected $table = 'qr_absensis';

    protected $fillable = [
        'dudi_id',
        'tanggal',
        'token',
        'berlaku_sampai',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'berlaku_sampai' => 'datetime',
        ];
    }

    public function dudi(): BelongsTo
    {
        return $this->belongsTo(Dudi::class);
    }
}
