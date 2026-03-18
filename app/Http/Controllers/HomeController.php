<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HeroCard;
use App\Models\Destination; // Import Destination model

class HomeController extends Controller
{
    public function index()
    {
        // Fetch featured destinations from database
        $featuredDestinations = Destination::get()
                                    ->map(function($destination) {
                                        return [
                                            'name' => $destination->name,
                                            'des' => $destination->short_description ?? $destination->description,
                                            'image' => asset($destination->image), // Convert to full URL
                                            'slug' => $destination->slug
                                        ];
                                    });

        // Agar koi featured destination nahi hai to pehle 5 active destinations lein
        if ($featuredDestinations->isEmpty()) {
            $featuredDestinations = Destination::where('active', true)
                                        ->orderBy('order')
                                        ->limit(5)
                                        ->get()
                                        ->map(function($destination) {
                                            return [
                                                'name' => $destination->name,
                                                'des' => $destination->short_description ?? $destination->description,
                                                'image' => asset($destination->image),
                                                'slug' => $destination->slug
                                            ];
                                        });
        }

        $heroCards = HeroCard::where('active', true)
                                    ->orderBy('order')
                                    ->get();

        return view('home', compact('featuredDestinations', 'heroCards'));
    }
}