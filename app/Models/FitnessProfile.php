<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FitnessProfile extends Model
{
    protected $fillable = [
        'user_id', 'height', 'weight', 'age', 'gender', 'goal', 'bmi', 'calorie_intake'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function progressEntries() {
        return $this->hasMany(ProgressEntry::class);
    }
}
