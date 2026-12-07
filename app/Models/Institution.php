<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Institution extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'parent_id',
        'name',
        'type',
        'code',
        'document',
        'active',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'settings' => 'array',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Institution::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Institution::class, 'parent_id');
    }

    public function coordinations(): HasMany
    {
        return $this->hasMany(Coordination::class, 'institution_id');
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class, 'institution_id');
    }

    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class, 'institution_id');
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class, 'institution_id');
    }

    public function academicTerms(): HasMany
    {
        return $this->hasMany(AcademicTerm::class, 'institution_id');
    }
}