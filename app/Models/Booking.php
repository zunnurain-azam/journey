<?php
// app/Models/Booking.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'date',
        'triptype',
        'origin',
        'destination',
        'status',
        'google_event_id'
    ];

    protected $casts = [
        'date' => 'date', // This ensures date is Carbon instance
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}