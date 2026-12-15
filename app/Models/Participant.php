<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participant extends Model
{
    protected $fillable = [
        'practical_training_id',
        'name',
    ];

    public function practicalTrainingDates(): HasMany
    {
        return $this->hasMany(PracticalTrainingDate::class);
    }
}
