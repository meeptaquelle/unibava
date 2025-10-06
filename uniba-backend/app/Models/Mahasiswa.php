<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
protected $table = 'mahasiswas';

protected $primaryKey = 'id';
protected $keyType = 'integer';
protected $fillable = [
    'id',
    'nim',
    'nama',
    'id_jurusan',
    'angkatan',
    'kelas',
];
}
