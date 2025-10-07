<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SIATProgramStudi extends Model
{
    protected $connection = 'siat';
    protected $table = 'programstudi';
    protected $primaryKey = 'id';
    protected $keyType = 'integer';
    protected $fillable = [
        'id',
        'programstudi',
        'eng',
        'akred',
        'tglakred',
        'skakred',
        'gelarlulus',
        'gelareng',
        'fakultas',
        'kode_programstudi',
        'kps',
        'nip',
    ];
}
