<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentStatus extends Model {
    protected $table = 'student_statuses';

    protected $primaryKey = 'id';
    protected $keyType = 'integer';
    protected $fillable = [
        'id',
        'name',
    ];
}