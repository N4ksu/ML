<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HeroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\Hero::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('lane')) {
            $query->where('lane', $request->lane);
        }

        $heroes = $query->paginate(10);
        
        if ($request->ajax() || $request->headers->get('X-Requested-With') == 'XMLHttpRequest') {
            // Future-proofing for AJAX search
        }

        return view('admin.heroes.index', compact('heroes'));
    }

    public function create()
    {
        return view('admin.heroes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique:heroes|max:255',
            'role' => 'required',
            'lane' => 'required',
            'difficulty' => 'integer|min:1|max:10',
            'meta_score' => 'numeric|min:0|max:10',
            'description' => 'nullable',
            'image_url' => 'nullable|url',
        ]);

        \App\Models\Hero::create($validated);

        return redirect()->route('admin.heroes.index')->with('success', 'Hero created successfully.');
    }

    public function show(\App\Models\Hero $hero)
    {
        return view('admin.heroes.show', compact('hero'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(\App\Models\Hero $hero)
    {
        return view('admin.heroes.edit', compact('hero'));
    }

    public function update(Request $request, \App\Models\Hero $hero)
    {
        $validated = $request->validate([
            'name' => 'required|max:255|unique:heroes,name,' . $hero->id,
            'role' => 'required',
            'lane' => 'required',
            'difficulty' => 'integer|min:1|max:10',
            'meta_score' => 'numeric|min:0|max:10',
            'description' => 'nullable',
            'image_url' => 'nullable|url',
        ]);

        $hero->update($validated);

        return redirect()->route('admin.heroes.index')->with('success', 'Hero updated successfully.');
    }

    public function destroy(\App\Models\Hero $hero)
    {
        $hero->delete();
        return redirect()->route('admin.heroes.index')->with('success', 'Hero deleted successfully.');
    }
}
