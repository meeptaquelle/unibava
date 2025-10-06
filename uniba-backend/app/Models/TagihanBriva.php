<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TagihanBriva extends Model
{
    protected $table = 'tagihan_brivas';
    protected $primaryKey = 'custCode';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'custCode',
        'nama',
        'amount',
        'keterangan',
        'status_singkron',
        'status_bayar',
        'status_copy',
    ];
}