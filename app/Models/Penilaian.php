<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penilaian extends Model
{
    protected $table = 'penilaians';

    protected $fillable = [
        'penempatan_id',
        'pembimbing_id',
        'nilai_disiplin',
        'nilai_kompetensi',
        'nilai_komunikasi',
        'nilai_tanggung_jawab',
        'nilai_akhir',
        'predikat',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'nilai_disiplin' => 'integer',
            'nilai_kompetensi' => 'integer',
            'nilai_komunikasi' => 'integer',
            'nilai_tanggung_jawab' => 'integer',
            'nilai_akhir' => 'decimal:2',
        ];
    }

    public function penempatan(): BelongsTo
    {
        return $this->belongsTo(Penempatan::class);
    }

    public function pembimbing(): BelongsTo
    {
        return $this->belongsTo(Pembimbing::class);
    }
}
