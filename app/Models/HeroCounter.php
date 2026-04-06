<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroCounter extends Model
{
    protected $fillable = [
        'hero_id', 'counter_hero_id', 'score', 'reason'
    ];

    public function hero()
    {
        return $this->belongsTo(Hero::class, 'hero_id');
    }

    public function counterHero()
    {
        return $this->belongsTo(Hero::class, 'counter_hero_id');
    }
}
