<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PracticalTraining extends Model
{
    protected $fillable = [
        'title',
        'number_of_participants',
        'application_start_date',
        'application_end_date',
        'practical_trainings_start_date',
        'practical_trainings_end_date',
    ];

    protected $casts= [
        'application_start_date' => 'date',
        'application_end_date' => 'date',
        'practical_trainings_start_date' => 'date',
        'practical_trainings_end_date' => 'date',
    ];

    public function trainingDates(): HasMany
    {
        return $this->hasMany(PracticalTrainingDate::class);
    }
}
