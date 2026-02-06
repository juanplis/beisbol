<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlayerStat extends Model
{
    protected $table = 'player_stats'; // Definimos el nombre exacto de la tabla

    protected $fillable = [
        'game_id', 'player_id', 'team_id', 'pos', 'vb', 'ca',
        'h', 'h2', 'h3', 'hr', 'ci', 'bb', 'gp', 'sf', 'k', 'br', 'al'
    ];

    // Relación con el Juego
    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    // Relación con el Jugador
    public function player()
    {
        return $this->belongsTo(Player::class);
    }
}
