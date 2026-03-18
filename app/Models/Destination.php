<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasFactory;

    protected $table = 'destinations';

    protected $fillable = [
        'name','slug','image','description','short_description','featured','order','active'
    ];

    protected $casts = [
        'featured' => 'boolean',
        'active' => 'boolean'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($destination) {
            $destination->slug = \Str::slug($destination->name);
        });
        
        static::updating(function ($destination) {
            $destination->slug = \Str::slug($destination->name);
        });
    }
}