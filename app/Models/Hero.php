<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hero extends Model
{
    protected $fillable = [
        'name', 'role', 'lane', 'specialty', 'difficulty', 'meta_score', 'description', 'image_url'
    ];

    public function patchChanges()
    {
        return $this->hasMany(PatchHeroChange::class);
    }

    public function counters()
    {
        return $this->hasMany(HeroCounter::class, 'hero_id');
    }

    public function counteredBy()
    {
        return $this->hasMany(HeroCounter::class, 'counter_hero_id');
    }

    public function synergies()
    {
        return $this->hasMany(HeroSynergy::class, 'hero_id');
    }
}
