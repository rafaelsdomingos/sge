<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Curriculum extends Model
{
    protected $table = 'curricula';

    protected $fillable = [
        'program_id',
        'name',
        'valid_from',
        'valid_until',
        'is_current',
    ];

    protected function casts(): array
    {
        return [
            'valid_from' => 'date',
            'valid_until' => 'date',
            'is_current' => 'boolean',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    public function curriculumModules(): HasMany
    {
        return $this->hasMany(CurriculumModule::class, 'curriculum_id');
    }

    public function schoolClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'curriculum_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(ProgramEnrollment::class, 'curriculum_id');
    }
}