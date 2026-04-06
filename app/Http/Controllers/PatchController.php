<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patches = \App\Models\Patch::orderBy('patch_date', 'desc')->paginate(10);
        return view('admin.patches.index', compact('patches'));
    }

    public function create()
    {
        return view('admin.patches.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'version_name' => 'required|unique:patches|max:255',
            'patch_date' => 'required|date',
            'title' => 'required|max:255',
            'summary' => 'nullable',
        ]);

        \App\Models\Patch::create($validated);

        return redirect()->route('admin.patches.index')->with('success', 'Patch created successfully.');
    }

    public function show(\App\Models\Patch $patch)
    {
        return view('admin.patches.show', compact('patch'));
    }

    public function edit(\App\Models\Patch $patch)
    {
        return view('admin.patches.edit', compact('patch'));
    }

    public function update(Request $request, \App\Models\Patch $patch)
    {
        $validated = $request->validate([
            'version_name' => 'required|max:255|unique:patches,version_name,' . $patch->id,
            'patch_date' => 'required|date',
            'title' => 'required|max:255',
            'summary' => 'nullable',
        ]);

        $patch->update($validated);

        return redirect()->route('admin.patches.index')->with('success', 'Patch updated successfully.');
    }

    public function destroy(\App\Models\Patch $patch)
    {
        $patch->delete();
        return redirect()->route('admin.patches.index')->with('success', 'Patch deleted successfully.');
    }

}
