<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'subtitle', 'description', 'image', 'order', 'active'
    ];

    // Optional: accessor to get full image URL
   public function getImageUrlAttribute()
    {
        if ($this->image && file_exists(public_path('img/hero/' . $this->image))) {
            return asset('img/hero/' . $this->image);
        }
        return asset('img/default-hero.jpg'); // fallback image
    }
}