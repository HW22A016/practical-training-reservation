<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PracticalTrainingDate extends Model
{
    protected $fillable = [
        'practical_training_id',
        'training_date',
    ];

    protected $casts= [
        'training_date' => 'date',
    ];

    public function practicalTraining(): BelongsTo
    {
        return $this->belongsTo(PracticalTraining::class);
    }

    public function participants():HasMany
    {
        return $this->hasMany(Participant::class, 'practical_training_dates_id');
    }
}
