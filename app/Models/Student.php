<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'registration_number',
        'birth_date',
        'document',
        'email',
        'phone',
        'extra',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'extra' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function programEnrollments(): HasMany
    {
        return $this->hasMany(ProgramEnrollment::class, 'student_id');
    }
}