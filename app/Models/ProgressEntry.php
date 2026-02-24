<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressEntry extends Model
{
    protected $fillable = ['fitness_profile_id', 'weight', 'bmi', 'logged_at'];

    public function profile() {
        return $this->belongsTo(FitnessProfile::class);
    }
}
