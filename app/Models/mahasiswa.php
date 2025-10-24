<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class mahasiswa extends Model
{
    // use HasFactory, Notifiable;

    protected $fillable = [
        'nim',
        'name',
        'tempat_lahir',
        'tanggal_lahir',
        'jurusan',  
        'angkatan',
        'max_sks',
    ];

    protected $table = "table_mahasiswa";

    public function matakuliah()
    {
        return $this->belongsToMany(Matakuliah::class, 'mahasiswa_matakuliah', 'id_mahasiswa', 'id_matakuliah');
    }


}
