<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    public $timestamps = true;
    protected $fillable = [
        'title','description','image','user_id','user_name',
    ];

    /**
     * Automatically set user_id and user_name when creating
     */
    protected static function booted()
    {
        static::creating(function ($post) {
            if (Auth::check()) {
                $post->user_id   = Auth::id();
                $post->user_name = Auth::user()->name;
            }
        });

        // Optional: auto-delete old image when a new one is set
        static::updating(function ($post) {
            if ($post->isDirty('image') && $post->getOriginal('image')) {
                $oldImage = $post->getOriginal('image');
                $path = public_path('img/' . $oldImage);
                if (file_exists($path)) {
                    unlink($path);
                }
            }
        });
    }

    /**
     * Optional: helper method to handle image upload
     * (can be called from controller or service)
     */
    public function uploadImage($imageFile): void
    {
        $imageName = time() . '.' . $imageFile->getClientOriginalExtension();
        $imageFile->move(public_path('img'), $imageName);
        $this->image = $imageName;
    }
}