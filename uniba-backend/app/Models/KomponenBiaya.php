<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomponenBiaya extends Model
{
    protected $table = 'komponen_biayas';
    protected $primaryKey = 'id';
    protected $fillable = [
    'id',
    'bkp',
    'sks',
    'jml_sksawal',
    'spfp',
    'ujian',
    'kkn',
    'wisuda',
    'pkkmb',
    'tes_pmb',
    'bantuan',
    'lain_lain',
    'ukt',
    'angkatan',
    'id_kelas',
    'id_jurusan',
    ];

    public function programStudi()
    {
        return $this->belongsTo(SIATProgramStudi::class, 'id_jurusan', 'kode_programstudi');
    }
}