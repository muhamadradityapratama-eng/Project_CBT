<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class PetugasUks extends UksModel
{
    protected $table = 'petugas_uks';

    protected $primaryKey = 'id_petugas';

    protected $fillable = [
        'nama_petugas',
        'jabatan',
        'no_telepon',
    ];

    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'id_petugas', 'id_petugas');
    }

    public function pemeriksaans(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class, 'id_petugas', 'id_petugas');
    }

    public function pemasukanObat(): HasMany
    {
        return $this->hasMany(PemasukanObat::class, 'id_petugas', 'id_petugas');
    }
}
