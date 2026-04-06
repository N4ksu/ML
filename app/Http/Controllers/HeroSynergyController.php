<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use App\Models\HeroSynergy;
use Illuminate\Http\Request;

class HeroSynergyController extends Controller
{
    public function index(Request $request)
    {
        $query = HeroSynergy::with(['hero', 'synergyHero']);

        if ($request->filled('hero_id')) {
            $query->where('hero_id', $request->hero_id);
        }

        if ($request->filled('synergy_hero_id')) {
            $query->where('synergy_hero_id', $request->synergy_hero_id);
        }

        $synergies = $query->latest()->paginate(15);
        $heroes = Hero::orderBy('name')->get();

        return view('admin.synergies.index', compact('synergies', 'heroes'));
    }

    public function create()
    {
        $heroes = Hero::orderBy('name')->get();
        return view('admin.synergies.create', compact('heroes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'hero_id' => 'required|exists:heroes,id',
            'synergy_hero_id' => 'required|exists:heroes,id|different:hero_id',
            'score' => 'required|integer|min:1|max:5',
            'reason' => 'nullable|string',
        ]);

        // Check for duplicate pair (either way)
        $exists = HeroSynergy::where(function($q) use ($request) {
                $q->where('hero_id', $request->hero_id)
                  ->where('synergy_hero_id', $request->synergy_hero_id);
            })->orWhere(function($q) use ($request) {
                $q->where('hero_id', $request->synergy_hero_id)
                  ->where('synergy_hero_id', $request->hero_id);
            })->exists();

        if ($exists) {
            return back()->withInput()->withErrors(['hero_id' => 'This synergy relationship already exists.']);
        }

        HeroSynergy::create($validated);

        return redirect()->route('admin.hero-synergies.index')->with('success', 'Synergy relationship added.');
    }

    public function edit(HeroSynergy $hero_synergy)
    {
        $heroes = Hero::orderBy('name')->get();
        return view('admin.synergies.edit', compact('hero_synergy', 'heroes'));
    }

    public function update(Request $request, HeroSynergy $hero_synergy)
    {
        $validated = $request->validate([
            'hero_id' => 'required|exists:heroes,id',
            'synergy_hero_id' => 'required|exists:heroes,id|different:hero_id',
            'score' => 'required|integer|min:1|max:5',
            'reason' => 'nullable|string',
        ]);

        // Check for duplicate pair excluding current
        $exists = HeroSynergy::where(function($q) use ($request) {
                $q->where('hero_id', $request->hero_id)
                  ->where('synergy_hero_id', $request->synergy_hero_id);
            })->orWhere(function($q) use ($request) {
                $q->where('hero_id', $request->synergy_hero_id)
                  ->where('synergy_hero_id', $request->hero_id);
            })->where('id', '!=', $hero_synergy->id)
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors(['hero_id' => 'This synergy relationship already exists.']);
        }

        $hero_synergy->update($validated);

        return redirect()->route('admin.hero-synergies.index')->with('success', 'Synergy relationship updated.');
    }

    public function destroy(HeroSynergy $hero_synergy)
    {
        $hero_synergy->delete();
        return redirect()->back()->with('success', 'Synergy relationship deleted.');
    }
}
