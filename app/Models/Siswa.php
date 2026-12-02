<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'nama',
        'kelas',
        'jurusan',
        'jenis_kelamin',
        'no_hp',
    ];

    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class);
    } 
}
