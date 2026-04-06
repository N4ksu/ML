<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatchHeroChange extends Model
{
    protected $fillable = [
        'patch_id', 'hero_id', 'change_type', 'description', 'impact_score'
    ];

    public function patch()
    {
        return $this->belongsTo(Patch::class);
    }

    public function hero()
    {
        return $this->belongsTo(Hero::class);
    }
}
