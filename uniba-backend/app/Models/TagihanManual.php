<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TagihanManual extends Model
{
    protected $table = 'tagihan_manual';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id',
        'custCode',
        'nim',
        'nama',
        'jenis_bayar',
        'jumlah_harus_bayar',
        'jumlah_sudah_bayar',
        'jumlah_belum_bayar',
        'semester',
        'status_singkron',
    ];
}