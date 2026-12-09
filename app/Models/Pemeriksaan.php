<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pemeriksaan extends UksModel
{
    protected $table = 'pemeriksaan';

    protected $primaryKey = 'id_pemeriksaan';

    protected $fillable = [
        'id_kunjungan',
        'id_petugas',
        'tanggal_pemeriksaan',
        'suhu_tubuh',
        'tekanan_darah',
        'hasil_pemeriksaan',
        'tindakan',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pemeriksaan' => 'datetime',
            'suhu_tubuh' => 'decimal:1',
        ];
    }

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(PetugasUks::class, 'id_petugas', 'id_petugas');
    }

    public function penggunaanObat(): HasMany
    {
        return $this->hasMany(PenggunaanObat::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }
}
