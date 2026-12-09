<?php

namespace App\Models;

class ArtikelKesehatan extends UksModel
{
    protected $table = 'artikel_kesehatan';

    protected $primaryKey = 'id_artikel';

    protected $fillable = [
        'judul',
        'isi',
        'tanggal_posting',
        'gambar',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_posting' => 'datetime',
        ];
    }
}
