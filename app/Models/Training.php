<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    use HasFactory;

    protected $fillable = [
        'trainer_id',     
        'title',          
        'description',    
        'price',          
        'duration',       
        'max_clients',    
    ];

    
    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

}