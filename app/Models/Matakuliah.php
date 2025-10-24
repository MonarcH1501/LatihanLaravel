<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    protected $table = "matakuliah";
    protected $fillable = [
        'kode_MK',
        'nama_matakuliah',
        'jurusan',  
        'id_dosen',
        'sks',
    ];

    public function mahasiswa()
    {
        return $this->belongsToMany(Mahasiswa::class, 'mahasiswa_matakuliah', 'id_matakuliah', 'id_mahasiswa');
    }


}
