<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PitcherStat extends Model
{
    protected $table = 'pitcher_stats';

    protected $fillable = [
        'game_id',
        'player_id',
        'd',    // Decisión (G/P/S)
        'ip',   // Innings Pitched
        'vb',   // Veces al bate (enfrentados)
        'h', 'h2', 'h3', 'hr',
        'cp',   // Carreras Permitidas
        'cl',   // Carreras Limpias
        'k', 'bb', 'gp', 'sf',
        'in',   // Boletos Intencionales
        'bk',   // Balks
        'al',   // Alineación / Bateadores enfrentados
        'lan'   // Lanzamientos totales
    ];

    public function game() { return $this->belongsTo(Game::class); }
    public function player() { return $this->belongsTo(Player::class); }


    // app/Models/Game.php

public function pitchingStats()
{
    // Un juego tiene muchas filas de estadísticas de lanzadores
    return $this->hasMany(PitcherStat::class);
}

public function stats()
{
    // Un juego tiene muchas filas de estadísticas de bateo
    return $this->hasMany(Stat::class);
}
}
