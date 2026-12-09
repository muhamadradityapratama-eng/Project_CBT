<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenilaianLayanan extends UksModel
{
    protected $table = 'penilaian_layanan';

    protected $primaryKey = 'id_penilaian';

    protected $fillable = [
        'id_siswa',
        'id_kunjungan',
        'rating',
        'komentar',
        'tanggal_penilaian',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_penilaian' => 'datetime',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }
}
