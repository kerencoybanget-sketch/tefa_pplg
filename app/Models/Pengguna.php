<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    protected $table = 'pengguna';

    protected $fillable = [
        'nama',
        'kelas',
        'jurusan',
        'no_hp',
    ];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'pengguna_id');
    }
}