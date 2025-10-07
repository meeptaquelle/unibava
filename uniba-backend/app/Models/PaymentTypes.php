<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTypes extends Model {
    protected $table = 'payment_types';

    protected $primaryKey = 'id';
    protected $keyType = 'integer';
    protected $fillable = [
        'id',
        'name',
        'payment_code',
    ];
}