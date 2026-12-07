<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramCycle extends Model
{
    protected $fillable = [
        'program_id',
        'name',
        'position',
        'duration_days',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    public function curriculumModules(): HasMany
    {
        return $this->hasMany(CurriculumModule::class, 'program_cycle_id');
    }

    public function schoolClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'start_cycle_id');
    }

    public function classPeriods(): HasMany
    {
        return $this->hasMany(ClassPeriod::class, 'program_cycle_id');
    }

    public function currentEnrollments(): HasMany
    {
        return $this->hasMany(ProgramEnrollment::class, 'current_cycle_id');
    }
}