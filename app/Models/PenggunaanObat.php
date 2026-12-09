<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenggunaanObat extends UksModel
{
    protected $table = 'penggunaan_obat';

    protected $primaryKey = 'id_penggunaan';

    protected $fillable = [
        'id_pemeriksaan',
        'id_obat',
        'jumlah',
        'keterangan',
        'tanggal_penggunaan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_penggunaan' => 'datetime',
        ];
    }

    public function pemeriksaan(): BelongsTo
    {
        return $this->belongsTo(Pemeriksaan::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'id_obat', 'id_obat');
    }
}
