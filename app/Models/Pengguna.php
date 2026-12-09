<?php

namespace App\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pengguna extends UksModel implements AuthenticatableContract
{
    use Authenticatable;

    protected $table = 'pengguna';

    protected $primaryKey = 'id_pengguna';

    protected $fillable = ['nama', 'email', 'kata_sandi', 'peran', 'foto', 'terakhir_masuk', 'status'];

    protected $hidden = ['kata_sandi'];

    protected function casts(): array
    {
        return [
            'kata_sandi' => 'hashed',
            'terakhir_masuk' => 'datetime',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'kata_sandi';
    }

    public function getAuthPassword(): string
    {
        return $this->kata_sandi;
    }

    public function siswa(): HasOne
    {
        return $this->hasOne(Siswa::class, 'id_pengguna', 'id_pengguna');
    }
}
