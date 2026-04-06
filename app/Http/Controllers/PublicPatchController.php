<?php

namespace App\Http\Controllers;

use App\Models\Patch;
use Illuminate\Http\Request;

class PublicPatchController extends Controller
{
    public function index(Request $request)
    {
        $query = Patch::query();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('version_name', 'like', '%' . $request->search . '%');
            });
        }

        $patches = $query->orderBy('patch_date', 'desc')->paginate(10);
        return view('patches.index', compact('patches'));
    }

    public function show(Patch $patch)
    {
        $patch->load('heroChanges.hero');
        return view('patches.show', compact('patch'));
    }
}
