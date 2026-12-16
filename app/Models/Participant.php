<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Participant extends Model
{
    protected $fillable = [
        'practical_training_dates_id',
        'name',
    ];

    public function practicalTrainingDate(): BelongsTo
    {
        return $this->belongsTo(PracticalTrainingDate::class, 'practical_training_dates_id');
    }
}
