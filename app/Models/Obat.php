<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends UksModel
{
    protected $table = 'obat';

    protected $primaryKey = 'id_obat';

    protected $fillable = [
        'id_kategori',
        'nama_obat',
        'satuan',
        'stok',
        'stok_minimum',
        'tanggal_kadaluarsa',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kadaluarsa' => 'date',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriObat::class, 'id_kategori', 'id_kategori');
    }

    public function pemasukans(): HasMany
    {
        return $this->hasMany(PemasukanObat::class, 'id_obat', 'id_obat');
    }

    public function penggunaans(): HasMany
    {
        return $this->hasMany(PenggunaanObat::class, 'id_obat', 'id_obat');
    }
}
