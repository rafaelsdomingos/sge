<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassPeriod extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'school_class_id',
        'program_cycle_id',
        'number',
        'name',
        'starts_on',
        'ends_on',
    ];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(ProgramCycle::class, 'program_cycle_id');
    }
}