<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CurriculumModule extends Model
{
    protected $fillable = [
        'curriculum_id',
        'module_id',
        'program_cycle_id',
        'program_track_id',
        'kind',
        'workload_hours',
        'credits',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'credits' => 'decimal:1',
        ];
    }

    public function curriculum(): BelongsTo
    {
        return $this->belongsTo(Curriculum::class, 'curriculum_id');
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'module_id');
    }

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(ProgramCycle::class, 'program_cycle_id');
    }

    public function track(): BelongsTo
    {
        return $this->belongsTo(ProgramTrack::class, 'program_track_id');
    }

    public function classOfferings(): HasMany
    {
        return $this->hasMany(ClassOffering::class, 'curriculum_module_id');
    }

    public function prerequisites(): BelongsToMany
    {
        return $this->belongsToMany(CurriculumModule::class, 'module_prerequisites', 'curriculum_module_id', 'required_module_id')->withPivot('type');
    }

    public function requiredBy(): BelongsToMany
    {
        return $this->belongsToMany(CurriculumModule::class, 'module_prerequisites', 'required_module_id', 'curriculum_module_id')->withPivot('type');
    }
}