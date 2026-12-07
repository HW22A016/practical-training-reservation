<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticalTrainingDate extends Model
{
    protected $fillable = [
        'practical_training_id',
        'participant_id',
        'training_date',
    ];

    protected $casts= [
        'training_date' => 'date',
    ];

    public function practicalTraining(): BelongsTo
    {
        return $this->belongsTo(PracticalTraining::class);
    }

    public function participant():BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }
}
