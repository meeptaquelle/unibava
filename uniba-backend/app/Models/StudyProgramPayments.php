<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyProgramPayments extends Model {
    protected $table = 'study_program_payments';

    protected $primaryKey = 'id';
    protected $keyType = 'integer';
    protected $fillable = [
        'id',
        'komponen_biaya_id',
        'payment_group_id',
        'payment_type_id',
        'phase_count',
    ];

    public function paymentGroup() {
        return $this->belongsTo(PaymentGroups::class, 'payment_group_id', 'id');
    }

    public function paymentType() {
        return $this->belongsTo(PaymentTypes::class, 'payment_type_id', 'id');
    }

    public function komponenBiaya() {
        return $this->belongsTo(KomponenBiaya::class, 'komponen_biaya_id', 'id');
    }
}