<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentGroups extends Model {
    protected $table = 'payment_groups';

    protected $primaryKey = 'id';
    protected $keyType = 'integer';
    protected $fillable = [
        'id',
        'name',
        'is_active',
    ];
}