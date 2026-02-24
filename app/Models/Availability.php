<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Availability extends Model
{
    protected $fillable = [
        'trainer_id',
        'date',
        'start_time',
        'end_time',
        'is_available',
        'is_booked'
    ];

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }
}