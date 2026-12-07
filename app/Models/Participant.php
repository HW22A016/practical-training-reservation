<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participant extends Model
{
    protected $fillable = [
        'name',
    ];

    public function practicalTrainingDates(): HasMany
    {
        return $this->hasMany(PracticalTrainingDate::class);
    }
}
