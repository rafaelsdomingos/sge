<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassEnrollment extends Model
{
    protected $fillable = [
        'program_enrollment_id',
        'school_class_id',
        'joined_on',
        'left_on',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'joined_on' => 'date',
            'left_on' => 'date',
        ];
    }

    public function programEnrollment(): BelongsTo
    {
        return $this->belongsTo(ProgramEnrollment::class, 'program_enrollment_id');
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    public function offeringEnrollments(): HasMany
    {
        return $this->hasMany(OfferingEnrollment::class, 'class_enrollment_id');
    }
}