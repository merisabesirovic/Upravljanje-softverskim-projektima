<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
     protected $fillable = [
        'user_id',       // ko je zakazao
        'trainer_id',    // kod koga je zakazao
        'training_id',   // koji trening
        'date',          // datum i vreme
        'status'         // pending, approved, rejected
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function trainer() {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function training() {
        return $this->belongsTo(Training::class);
    }
}
