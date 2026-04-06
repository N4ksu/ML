<?php

namespace App\Http\Controllers;

use App\Models\Patch;
use App\Models\Hero;
use App\Models\PatchHeroChange;
use Illuminate\Http\Request;

class PatchHeroChangeController extends Controller
{
    public function index(Request $request)
    {
        $query = PatchHeroChange::with(['patch', 'hero']);

        if ($request->filled('patch_id')) {
            $query->where('patch_id', $request->patch_id);
        }

        if ($request->filled('change_type')) {
            $query->where('change_type', $request->change_type);
        }

        if ($request->filled('hero_id')) {
            $query->where('hero_id', $request->hero_id);
        }

        $changes = $query->latest()->paginate(15);
        $patches = Patch::orderBy('patch_date', 'desc')->get();
        $heroes = Hero::orderBy('name')->get();

        return view('admin.patch_changes.index', compact('changes', 'patches', 'heroes'));
    }

    public function create(Request $request)
    {
        $patches = Patch::orderBy('patch_date', 'desc')->get();
        $heroes = Hero::orderBy('name')->get();
        $selected_patch = $request->patch_id;

        return view('admin.patch_changes.create', compact('patches', 'heroes', 'selected_patch'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patch_id' => 'required|exists:patches,id',
            'hero_id' => 'required|exists:heroes,id',
            'change_type' => 'required|in:buff,nerf,adjust,revamp',
            'description' => 'required',
            'impact_score' => 'numeric|min:-10|max:10',
        ]);

        PatchHeroChange::create($validated);

        return redirect()->route('admin.patch-changes.index', ['patch_id' => $request->patch_id])
            ->with('success', 'Hero change added successfully.');
    }

    public function edit(PatchHeroChange $patch_change)
    {
        $patches = Patch::orderBy('patch_date', 'desc')->get();
        $heroes = Hero::orderBy('name')->get();

        return view('admin.patch_changes.edit', compact('patch_change', 'patches', 'heroes'));
    }

    public function update(Request $request, PatchHeroChange $patch_change)
    {
        $validated = $request->validate([
            'patch_id' => 'required|exists:patches,id',
            'hero_id' => 'required|exists:heroes,id',
            'change_type' => 'required|in:buff,nerf,adjust,revamp',
            'description' => 'required',
            'impact_score' => 'numeric|min:-10|max:10',
        ]);

        $patch_change->update($validated);

        return redirect()->route('admin.patch-changes.index', ['patch_id' => $request->patch_id])
            ->with('success', 'Hero change updated successfully.');
    }

    public function destroy(PatchHeroChange $patch_change)
    {
        $patch_change->delete();
        return redirect()->back()->with('success', 'Hero change deleted successfully.');
    }
}
