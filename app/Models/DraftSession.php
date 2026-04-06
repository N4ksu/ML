<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DraftSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ally_picks_json',
        'enemy_picks_json',
        'banned_heroes_json',
        'result_json',
    ];

    protected $casts = [
        'ally_picks_json' => 'array',
        'enemy_picks_json' => 'array',
        'banned_heroes_json' => 'array',
        'result_json' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
