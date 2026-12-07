<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfferingEnrollment extends Model
{
    protected $fillable = [
        'program_enrollment_id',
        'class_offering_id',
        'class_enrollment_id',
        'starts_on',
        'ends_on',
        'status',
        'final_grade',
        'attendance_percent',
    ];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'final_grade' => 'decimal:2',
            'attendance_percent' => 'decimal:2',
        ];
    }

    public function programEnrollment(): BelongsTo
    {
        return $this->belongsTo(ProgramEnrollment::class, 'program_enrollment_id');
    }

    public function classOffering(): BelongsTo
    {
        return $this->belongsTo(ClassOffering::class, 'class_offering_id');
    }

    public function classEnrollment(): BelongsTo
    {
        return $this->belongsTo(ClassEnrollment::class, 'class_enrollment_id');
    }
}