<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use App\Models\Patch;
use App\Models\PatchHeroChange;
use App\Models\HeroCounter;
use App\Models\HeroSynergy;
use App\Models\DraftSession;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_heroes' => Hero::count(),
            'total_patches' => Patch::count(),
            'total_hero_changes' => PatchHeroChange::count(),
            'total_counters' => HeroCounter::count(),
            'total_synergies' => HeroSynergy::count(),
            'total_drafts' => DraftSession::count(),
        ];

        $latest_heroes = Hero::latest('updated_at')->take(5)->get();
        $latest_patches = Patch::latest('patch_date')->take(5)->get();
        $latest_changes = PatchHeroChange::with(['hero', 'patch'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latest_heroes', 'latest_patches', 'latest_changes'));
    }
}
