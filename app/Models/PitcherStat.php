<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PitcherStat extends Model
{
    protected $table = 'pitcher_stats';

    protected $fillable = [
        'game_id', 'player_id', 'd', 'ip', 'vb', 'h', 'h2', 'h3',
        'hr', 'cp', 'cl', 'k', 'bb', 'gp', 'sf', 'bk', 'lan'
    ];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function player()
    {
        return $this->belongsTo(Player::class);
    }
}
