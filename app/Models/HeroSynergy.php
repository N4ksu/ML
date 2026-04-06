<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSynergy extends Model
{
    protected $fillable = [
        'hero_id', 'synergy_hero_id', 'score', 'reason'
    ];

    public function hero()
    {
        return $this->belongsTo(Hero::class, 'hero_id');
    }

    public function synergyHero()
    {
        return $this->belongsTo(Hero::class, 'synergy_hero_id');
    }
}
