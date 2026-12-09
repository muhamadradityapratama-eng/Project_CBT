<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rujukan extends UksModel
{
    protected $table = 'rujukan';

    protected $primaryKey = 'id_rujukan';

    protected $fillable = [
        'id_kunjungan',
        'instansi_tujuan',
        'alasan',
        'tanggal_rujukan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_rujukan' => 'date',
        ];
    }

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }
}
