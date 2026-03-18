<?php

namespace App\Services;

use App\Models\HeroCard;
use Illuminate\Support\Facades\Storage;

class HeroService
{
    public function create(array $data, $image = null)
    {
        if ($image) {
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path('img/hero'), $imageName);
            $data['image'] = $imageName;
        }

        // Default values
        $data['order'] = $data['order'] ?? 0;
        $data['active'] = $data['active'] ?? true;

        return HeroCard::create($data);
    }

    public function update(HeroCard $heroCard, array $data, $image = null)
    {
        if ($image) {
            // Delete old image
            if ($heroCard->image && file_exists(public_path('img/hero/' . $heroCard->image))) {
                unlink(public_path('img/hero/' . $heroCard->image));
            }

            $imageName = time() . '.' . $image->extension();
            $image->move(public_path('img/hero'), $imageName);
            $data['image'] = $imageName;
        }

        $heroCard->update($data);
        return $heroCard;
    }

    public function delete(HeroCard $heroCard)
    {
        // Delete image
        if ($heroCard->image && file_exists(public_path('img/hero/' . $heroCard->image))) {
            unlink(public_path('img/hero/' . $heroCard->image));
        }

        return $heroCard->delete();
    }

    public function getActiveCards()
    {
        return HeroCard::where('active', true)
                      ->orderBy('order')
                      ->get();
    }
}