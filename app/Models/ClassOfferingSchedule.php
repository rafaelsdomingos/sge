<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassOfferingSchedule extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'class_offering_id',
        'weekday',
        'starts_at',
        'ends_at',
        'room',
    ];

    public function classOffering(): BelongsTo
    {
        return $this->belongsTo(ClassOffering::class, 'class_offering_id');
    }
}