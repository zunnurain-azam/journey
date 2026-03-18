<?php

namespace App\Http\Controllers;

use App\Models\HeroCard;
use App\Services\HeroService;
use Illuminate\Http\Request;

class AdminHeroController extends Controller
{
    protected $heroService;

    public function __construct(HeroService $heroService)
    {
        $this->heroService = $heroService;
    }

    public function index()
    {
        $heroCards = HeroCard::orderBy('order')->get();
        return view('admin.home.hero.managehero', compact('heroCards'));
    }

    public function create()
    {
        return view('admin.home.hero.addHero'); // ✅ Sahi
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'order' => 'nullable|integer',
            'active' => 'nullable|boolean'
        ]);

        $this->heroService->create(
            $request->except('image'),
            $request->file('image')
        );

        // 🔥 FIX: 'admin.hero.index' ki jagah 'admin.home.index'
        return redirect()->route('admin.home.index')
                         ->with('status', 'Hero card created successfully!');
    }

    public function edit(HeroCard $heroCard)
    {
        return view('admin.home.editHero', compact('heroCard')); // ✅ Sahi
    }

    public function update(Request $request, HeroCard $heroCard)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'order' => 'nullable|integer',
            'active' => 'nullable|boolean'
        ]);

        $this->heroService->update(
            $heroCard,
            $request->except('image'),
            $request->file('image')
        );

        // 🔥 FIX: 'admin.hero.index' ki jagah 'admin.home.index'
        return redirect()->route('admin.home.index')
                         ->with('status', 'Hero card updated successfully!');
    }

    public function destroy(HeroCard $heroCard)
    {
        $this->heroService->delete($heroCard);

        // 🔥 FIX: 'admin.hero.index' ki jagah 'admin.home.index'
        return redirect()->route('admin.home.index')
                         ->with('status', 'Hero card deleted successfully!');
    }
}