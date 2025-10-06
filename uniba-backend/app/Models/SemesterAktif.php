<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SemesterAktif extends Model
{
protected $table = 'semester_aktif';

protected $primaryKey = 'id';

protected $keyType = 'integer';

protected $fillable = [
    'id',
    'kode_tahun_akademik',
    'status',
];
public $timestamps = false;
}