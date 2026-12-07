<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProgramEnrollment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'program_id',
        'curriculum_id',
        'program_track_id',
        'current_cycle_id',
        'registration_number',
        'enrolled_on',
        'expected_end_on',
        'completed_on',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'enrolled_on' => 'date',
            'expected_end_on' => 'date',
            'completed_on' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    public function curriculum(): BelongsTo
    {
        return $this->belongsTo(Curriculum::class, 'curriculum_id');
    }

    public function track(): BelongsTo
    {
        return $this->belongsTo(ProgramTrack::class, 'program_track_id');
    }

    public function currentCycle(): BelongsTo
    {
        return $this->belongsTo(ProgramCycle::class, 'current_cycle_id');
    }

    public function classEnrollments(): HasMany
    {
        return $this->hasMany(ClassEnrollment::class, 'program_enrollment_id');
    }

    public function offeringEnrollments(): HasMany
    {
        return $this->hasMany(OfferingEnrollment::class, 'program_enrollment_id');
    }
}