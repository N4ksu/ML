<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use App\Models\HeroCounter;
use Illuminate\Http\Request;

class HeroCounterController extends Controller
{
    public function index(Request $request)
    {
        $query = HeroCounter::with(['hero', 'counterHero']);

        if ($request->filled('hero_id')) {
            $query->where('hero_id', $request->hero_id);
        }

        if ($request->filled('counter_hero_id')) {
            $query->where('counter_hero_id', $request->counter_hero_id);
        }

        $counters = $query->latest()->paginate(15);
        $heroes = Hero::orderBy('name')->get();

        return view('admin.counters.index', compact('counters', 'heroes'));
    }

    public function create()
    {
        $heroes = Hero::orderBy('name')->get();
        return view('admin.counters.create', compact('heroes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'hero_id' => 'required|exists:heroes,id',
            'counter_hero_id' => 'required|exists:heroes,id|different:hero_id',
            'score' => 'required|integer|min:1|max:5',
            'reason' => 'nullable|string',
        ]);

        // Check for duplicate pair
        $exists = HeroCounter::where('hero_id', $request->hero_id)
            ->where('counter_hero_id', $request->counter_hero_id)
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors(['hero_id' => 'This counter relationship already exists.']);
        }

        HeroCounter::create($validated);

        return redirect()->route('admin.hero-counters.index')->with('success', 'Counter relationship added.');
    }

    public function edit(HeroCounter $hero_counter)
    {
        $heroes = Hero::orderBy('name')->get();
        return view('admin.counters.edit', compact('hero_counter', 'heroes'));
    }

    public function update(Request $request, HeroCounter $hero_counter)
    {
        $validated = $request->validate([
            'hero_id' => 'required|exists:heroes,id',
            'counter_hero_id' => 'required|exists:heroes,id|different:hero_id',
            'score' => 'required|integer|min:1|max:5',
            'reason' => 'nullable|string',
        ]);

        // Check for duplicate pair excluding current
        $exists = HeroCounter::where('hero_id', $request->hero_id)
            ->where('counter_hero_id', $request->counter_hero_id)
            ->where('id', '!=', $hero_counter->id)
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors(['hero_id' => 'This counter relationship already exists.']);
        }

        $hero_counter->update($validated);

        return redirect()->route('admin.hero-counters.index')->with('success', 'Counter relationship updated.');
    }

    public function destroy(HeroCounter $hero_counter)
    {
        $hero_counter->delete();
        return redirect()->back()->with('success', 'Counter relationship deleted.');
    }
}
