<?php

namespace App\Models;

class Pengumuman extends UksModel
{
    protected $table = 'pengumuman';

    protected $primaryKey = 'id_pengumuman';

    protected $fillable = [
        'judul',
        'isi',
        'tanggal_posting',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_posting' => 'datetime',
        ];
    }
}
