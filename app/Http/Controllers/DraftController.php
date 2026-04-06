<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use App\Models\HeroCounter;
use App\Models\HeroSynergy;
use App\Models\PatchHeroChange;
use App\Models\DraftSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DraftController extends Controller
{
    public function index()
    {
        $heroes = Hero::orderBy('name')->get();
        return view('draft.index', compact('heroes'));
    }

    public function history()
    {
        $sessions = DraftSession::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('draft.history', compact('sessions'));
    }

    public function analyze(Request $request)
    {
        $data = $this->getDraftAnalysis($request);
        
        // Save Session
        $this->saveSession($request, $data);

        return response()->json($data);
    }

    public function results(Request $request)
    {
        $data = $this->getDraftAnalysis($request);
        
        // Save Session
        $this->saveSession($request, $data);

        // Load full hero models for the view
        $data['allyHeroes'] = Hero::whereIn('id', array_filter($request->input('allies', [])))->get();
        $data['enemyHeroes'] = Hero::whereIn('id', array_filter($request->input('enemies', [])))->get();
        $data['banHeroes'] = Hero::whereIn('id', array_filter($request->input('bans', [])))->get();

        return view('draft.results', $data);
    }

    private function saveSession(Request $request, $result)
    {
        DraftSession::create([
            'user_id' => Auth::id(),
            'ally_picks_json' => array_filter($request->input('allies', [])),
            'enemy_picks_json' => array_filter($request->input('enemies', [])),
            'banned_heroes_json' => array_filter($request->input('bans', [])),
            'result_json' => $result,
        ]);
    }

    private function getDraftAnalysis(Request $request)
    {
        $allies = array_filter($request->input('allies', []));
        $enemies = array_filter($request->input('enemies', []));
        $bans = array_filter($request->input('bans', []));

        $allyHeroes = Hero::whereIn('id', $allies)->get();
        $enemyHeroes = Hero::whereIn('id', $enemies)->get();
        $banIds = array_merge($allies, $enemies, $bans);

        // Composition Analysis
        $hasFrontline = $allyHeroes->contains(fn($h) => $h->role == 'Tank' || str_contains(strtolower($h->specialty), 'durability'));
        $hasMagic = $allyHeroes->contains(fn($h) => $h->role == 'Mage' || str_contains(strtolower($h->specialty), 'magic'));
        $hasPhysical = $allyHeroes->contains(fn($h) => in_array($h->role, ['Marksman', 'Assassin']) || ($h->role == 'Fighter' && !str_contains(strtolower($h->specialty), 'magic')));
        $hasCC = $allyHeroes->contains(fn($h) => str_contains(strtolower($h->specialty), 'control'));
        $fragileCount = $allyHeroes->filter(fn($h) => in_array($h->role, ['Marksman', 'Mage', 'Support']))->count();
        
        $enemyHighMobility = $enemyHeroes->contains(fn($h) => str_contains(strtolower($h->specialty), 'mobility') || str_contains(strtolower($h->specialty), 'blink'));

        $warnings = [];
        if (count($allies) > 0) {
            if (!$hasFrontline) $warnings[] = "Your team lacks a Frontline/Tank.";
            if (!$hasMagic) $warnings[] = "Your team lacks Magic Damage.";
            if (!$hasPhysical) $warnings[] = "Your team lacks Physical Damage.";
            if (!$hasCC) $warnings[] = "Your team lacks Crowd Control.";
            if ($fragileCount >= 3) $warnings[] = "Your team is too fragile.";
        }
        if ($enemyHighMobility) $warnings[] = "Enemy has high mobility. Consider heroes with hard CC.";

        $roleCounts = array_count_values($allyHeroes->pluck('role')->toArray());
        $availableHeroes = Hero::whereNotIn('id', $banIds)->get();
        $suggestions = [];

        foreach ($availableHeroes as $hero) {
            $metaContribution = $hero->meta_score * 0.5;
            $synergyContribution = 0;
            $counterContribution = 0;
            $compositionBonus = 0;
            $balancePenalty = 0;
            $explanations = [];

            if (!$hasFrontline && ($hero->role == 'Tank' || str_contains(strtolower($hero->specialty), 'durability'))) {
                $compositionBonus += 15;
                $explanations[] = "Provides much needed Frontline";
            }
            if (!$hasMagic && ($hero->role == 'Mage' || str_contains(strtolower($hero->specialty), 'magic'))) {
                $compositionBonus += 10;
                $explanations[] = "Provides needed Magic Damage";
            }
            if (!$hasCC && str_contains(strtolower($hero->specialty), 'control')) {
                $compositionBonus += 8;
                $explanations[] = "Adds vital Crowd Control";
            }

            $currentRoleCount = $roleCounts[$hero->role] ?? 0;
            if ($currentRoleCount >= 1 && in_array($hero->role, ['Marksman', 'Mage', 'Jungle'])) {
                $balancePenalty += 15;
            } elseif ($currentRoleCount >= 2) {
                $balancePenalty += 20;
            }

            foreach ($allies as $allyId) {
                $synergy = HeroSynergy::where(function($q) use ($hero, $allyId) {
                    $q->where('hero_id', $hero->id)->where('synergy_hero_id', $allyId);
                })->orWhere(function($q) use ($hero, $allyId) {
                    $q->where('hero_id', $allyId)->where('synergy_hero_id', $hero->id);
                })->first();
                if ($synergy) {
                    $synergyContribution += ($synergy->score * 2.5);
                    $explanations[] = "Synergy with teammate's " . Hero::find($allyId)->name;
                }
            }

            foreach ($enemies as $enemyId) {
                $counter = HeroCounter::where('hero_id', $hero->id)->where('counter_hero_id', $enemyId)->first();
                if ($counter) {
                    $counterContribution += ($counter->score * 4);
                    $explanations[] = "Counters enemy " . Hero::find($enemyId)->name;
                }
                $counteredBy = HeroCounter::where('hero_id', $enemyId)->where('counter_hero_id', $hero->id)->first();
                if ($counteredBy) {
                    $counterContribution -= ($counteredBy->score * 6);
                    $explanations[] = "Vulnerable to enemy " . Hero::find($enemyId)->name;
                }
            }

            $finalScore = $metaContribution + $synergyContribution + $counterContribution + $compositionBonus - $balancePenalty;

            $suggestions[] = [
                'hero' => $hero,
                'final_score' => round($finalScore, 1),
                'meta_contribution' => round($metaContribution, 1),
                'synergy_contribution' => round($synergyContribution, 1),
                'counter_contribution' => round($counterContribution, 1),
                'composition_bonus' => round($compositionBonus, 1),
                'explanations' => array_unique($explanations)
            ];
        }

        usort($suggestions, fn($a, $b) => $b['final_score'] <=> $a['final_score']);

        return [
            'suggestions' => array_slice($suggestions, 0, 5),
            'warnings' => $warnings
        ];
    }
}
