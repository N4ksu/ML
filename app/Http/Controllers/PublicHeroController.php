<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use Illuminate\Http\Request;

class PublicHeroController extends Controller
{
    public function index(Request $request)
    {
        $query = Hero::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('lane')) {
            $query->where('lane', $request->lane);
        }

        $heroes = $query->orderBy('name')->paginate(12);

        return view('heroes.index', compact('heroes'));
    }

    public function show(Hero $hero)
    {
        $hero->load([
            'patchChanges.patch',
            'counters.counterHero',
            'counteredBy.hero',
            'synergies.synergyHero'
        ]);

        return view('heroes.show', compact('hero'));
    }
}
