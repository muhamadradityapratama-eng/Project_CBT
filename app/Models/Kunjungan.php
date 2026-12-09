<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kunjungan extends UksModel
{
    protected $table = 'kunjungan';

    protected $primaryKey = 'id_kunjungan';

    protected $fillable = [
        'id_siswa',
        'id_petugas',
        'tanggal_kunjungan',
        'keluhan',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'datetime',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(PetugasUks::class, 'id_petugas', 'id_petugas');
    }

    public function pemeriksaan(): HasOne
    {
        return $this->hasOne(Pemeriksaan::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function rujukan(): HasOne
    {
        return $this->hasOne(Rujukan::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function penilaian(): HasOne
    {
        return $this->hasOne(PenilaianLayanan::class, 'id_kunjungan', 'id_kunjungan');
    }
}
