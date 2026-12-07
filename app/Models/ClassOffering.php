<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassOffering extends Model
{
    protected $fillable = [
        'school_class_id',
        'curriculum_module_id',
        'name',
        'workload_hours',
        'is_shared',
        'capacity',
        'starts_on',
        'ends_on',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_shared' => 'boolean',
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    public function curriculumModule(): BelongsTo
    {
        return $this->belongsTo(CurriculumModule::class, 'curriculum_module_id');
    }

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(Teacher::class, 'class_offering_teachers', 'class_offering_id', 'teacher_id')->withPivot('role');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(ClassOfferingSchedule::class, 'class_offering_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(OfferingEnrollment::class, 'class_offering_id');
    }

    /** Nome da oferta: o do módulo da matriz, ou o próprio nome (oficinas avulsas). */
    protected function displayName(): Attribute
    {
        return Attribute::get(fn () => $this->curriculumModule?->module?->name ?? $this->name);
    }
}