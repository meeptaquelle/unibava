<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TagihanBrivaCopy extends Model
{
    protected $table = 'tagihanbriva_copy';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id',
        'custCode',
        'npm',
        'nama',
        'semester',
        'prodi',
        'amount',
        'keterangan',
        'status_singkron',
        'status_bayar',
        'detail',
        'expiredDate',
    ];
}