<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriObat extends UksModel
{
    protected $table = 'kategori_obat';

    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'nama_kategori',
    ];

    public function obat(): HasMany
    {
        return $this->hasMany(Obat::class, 'id_kategori', 'id_kategori');
    }
}
