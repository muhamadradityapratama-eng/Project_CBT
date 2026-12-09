<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemasukanObat extends UksModel
{
    protected $table = 'pemasukan_obat';

    protected $primaryKey = 'id_pemasukan';

    protected $fillable = [
        'id_obat',
        'id_petugas',
        'tanggal_pemasukan',
        'jumlah',
        'sumber_pemasukan',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pemasukan' => 'date',
        ];
    }

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'id_obat', 'id_obat');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(PetugasUks::class, 'id_petugas', 'id_petugas');
    }
}
