<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends UksModel
{
    protected $table = 'kelas';

    protected $primaryKey = 'id_kelas';

    protected $fillable = [
        'nama_kelas',
        'jurusan',
        'wali_kelas',
    ];

    public function siswas(): HasMany
    {
        return $this->hasMany(Siswa::class, 'id_kelas', 'id_kelas');
    }
}
