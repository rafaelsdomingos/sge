<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Program extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'institution_id',
        'coordination_id',
        'program_type_id',
        'name',
        'code',
        'description',
        'cycle_type',
        'custom_cycle_days',
        'enrollment_mode',
        'cycles_count',
        'total_workload_hours',
        'settings',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class, 'institution_id');
    }

    public function coordination(): BelongsTo
    {
        return $this->belongsTo(Coordination::class, 'coordination_id');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(ProgramType::class, 'program_type_id');
    }

    public function cycles(): HasMany
    {
        return $this->hasMany(ProgramCycle::class, 'program_id');
    }

    public function tracks(): HasMany
    {
        return $this->hasMany(ProgramTrack::class, 'program_id');
    }

    public function curricula(): HasMany
    {
        return $this->hasMany(Curriculum::class, 'program_id');
    }

    public function currentCurriculum(): HasOne
    {
        return $this->hasOne(Curriculum::class, 'program_id')->where('is_current', true);
    }

    public function schoolClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'program_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(ProgramEnrollment::class, 'program_id');
    }
}