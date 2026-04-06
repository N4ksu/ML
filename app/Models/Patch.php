<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patch extends Model
{
    protected $fillable = [
        'version_name', 'patch_date', 'title', 'summary'
    ];

    public function heroChanges()
    {
        return $this->hasMany(PatchHeroChange::class);
    }
}
