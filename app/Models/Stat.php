<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stat extends Model
{
    use HasFactory;

    protected $fillable = [
    'game_id',
    'player_id',
    'action',
    'vb',
    'h',
    'h2', // Añadido
    'h3', // Añadido
    'hr', // Añadido
    'ca',
    'ci',
    'bb',
    'gp', // Añadido (Golpeado)
    'sf', // Añadido (Sacrificio Fly)
    'k'
];
    // Relación: Una estadística pertenece a un Juego
    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    // Relación: Una estadística pertenece a un Jugador
    public function player()
    {
        return $this->belongsTo(Player::class);
    }
}
