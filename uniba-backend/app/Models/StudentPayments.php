<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPayments extends Model {
    protected $table = 'student_payments';

    protected $primaryKey = 'id';
    protected $keyType = 'integer';
    protected $fillable = [
        'id',
        'payment_phase_id',
        'payment_type_id',
        'custcode_metadata',
        'nama',
        'amount',
        'generated',
        'student_status_id',
    ];

    public function paymentPhase() {
        return $this->belongsTo(PaymentPhases::class, 'payment_phase_id', 'id');
    }

    public function paymentType() {
        return $this->belongsTo(PaymentTypes::class, 'payment_type_id', 'id');
    }

    public function studentStatus() {
        return $this->belongsTo(StudentStatus::class, 'student_status_id', 'id');
    }
}
