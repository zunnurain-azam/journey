<?php
// app/Models/User.php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'country',
        'google_token',        // ✅ Added
        'google_refresh_token' // ✅ Added
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'google_token',        // ✅ Hide sensitive data
        'google_refresh_token' // ✅ Hide sensitive data
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'google_token' => 'json', // ✅ Important: JSON cast
        ];
    }

    public function bookings()
{
    return $this->hasMany(Booking::class);
}

    /**
     * Check if user has connected Google Calendar
     */
    public function hasGoogleCalendarConnected(): bool
    {
        return !is_null($this->google_token);
    }

    /**
     * Get Google Calendar token as array
     */
    public function getGoogleTokenArray(): ?array
    {
        if (is_string($this->google_token)) {
            return json_decode($this->google_token, true);
        }
        return $this->google_token;
    }
}