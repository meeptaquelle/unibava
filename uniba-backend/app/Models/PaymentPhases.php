<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentPhases extends Model {
    protected $table = 'payment_phases';

    protected $primaryKey = 'id';
    protected $keyType = 'integer';
    protected $fillable = [
        'id',
        'study_program_payment_id',
        'phase',
        'start_datetime_display',
        'end_datetime_display',
        'start_datetime_payment',
        'end_datetime_payment',
        'semester_code',
    ];

    public function studyProgramPayment() {
        return $this->belongsTo(StudyProgramPayments::class, 'study_program_payment_id');
    }
}