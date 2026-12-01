<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Patient;

class Exam extends Model
{
    protected $table = 'exams';
    protected $fillable = [
        'path'
    ];

    public function patients()
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'id');
    }
}
