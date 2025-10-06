<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
protected $table = 'jurusans';

protected $primaryKey = 'kode_jurusan';
public $incrementing = false;
protected $keyType = 'string';
protected $fillable = [
    'kode_jurusan',
    'jurusan',
    'kode_programstudi',
    'created_at',
    'updated_at',
];
}
