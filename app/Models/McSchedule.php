<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class McSchedule extends Model
{
    protected $fillable = ['date', 'status', 'max_bookings', 'current_bookings'];
    
    protected $casts = [
        'date' => 'date'
    ];
}