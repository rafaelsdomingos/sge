<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchoolClass extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'program_id',
        'curriculum_id',
        'start_cycle_id',
        'academic_term_id',
        'name',
        'code',
        'shift',
        'starts_on',
        'periods_count',
        'ends_on',
        'capacity',
        'enrollment_opens_on',
        'enrollment_closes_on',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'enrollment_opens_on' => 'date',
            'enrollment_closes_on' => 'date',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    public function curriculum(): BelongsTo
    {
        return $this->belongsTo(Curriculum::class, 'curriculum_id');
    }

    public function startCycle(): BelongsTo
    {
        return $this->belongsTo(ProgramCycle::class, 'start_cycle_id');
    }

    public function academicTerm(): BelongsTo
    {
        return $this->belongsTo(AcademicTerm::class, 'academic_term_id');
    }

    public function periods(): HasMany
    {
        return $this->hasMany(ClassPeriod::class, 'school_class_id');
    }

    public function offerings(): HasMany
    {
        return $this->hasMany(ClassOffering::class, 'school_class_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(ClassEnrollment::class, 'school_class_id');
    }
}