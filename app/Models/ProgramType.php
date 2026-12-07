<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramType extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'default_cycle_type',
        'default_enrollment_mode',
        'uses_cycles',
        'uses_curriculum',
    ];

    protected function casts(): array
    {
        return [
            'uses_cycles' => 'boolean',
            'uses_curriculum' => 'boolean',
        ];
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class, 'program_type_id');
    }
}