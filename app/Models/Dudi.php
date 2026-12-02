<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dudi extends Model
{
    protected $table = 'dudis';

    protected $fillable = [
        'nama',
        'bidang',
        'alamat',
        'kota',
        'kontak_person',
        'no_telp',
        'email',
        'jurusan_id',
        'kuota',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'kuota' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function penempatans(): HasMany
    {
        return $this->hasMany(Penempatan::class);
    }

    public function qrAbsensis(): HasMany
    {
        return $this->hasMany(QrAbsensi::class);
    }
}
