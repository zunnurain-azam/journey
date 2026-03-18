<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlaceController extends Controller
{
    public function index()
    {
        $places = Place::latest()->get();
        return view('admin.places.manage_places', compact('places'));
    }

    public function create()
    {
        return view('admin.places.add_place');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('places', 'public');
        }

        Place::create($validated);

        return redirect()->route('admin.place.index')
                         ->with('status', 'Place added successfully!');
    }

    public function edit(Place $place)
    {
        return view('admin.places.update_place', compact('place'));
    }

    public function update(Request $request, Place $place)
    {
        $validated = $request->validate([
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120'
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($place->image) {
                Storage::disk('public')->delete($place->image);
            }
            $validated['image'] = $request->file('image')->store('places', 'public');
        }

        $place->update($validated);

        return redirect()->route('admin.place.index')
                         ->with('status', 'Place updated successfully!');
    }

    public function destroy(Place $place)
    {
        if ($place->image) {
            Storage::disk('public')->delete($place->image);
        }
        $place->delete();

        return redirect()->route('admin.place.index')
                         ->with('status', 'Place deleted successfully!');
    }
}