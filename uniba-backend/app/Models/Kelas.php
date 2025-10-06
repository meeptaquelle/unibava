<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
protected $table = 'kelas';

protected $fillable = [
    'id',
    'nama',
    'kode',
    'created_at',
    'updated_at',
];
}
