<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    use HasFactory;

    protected $table = 'players';

    protected $fillable = [
        'team_id',
        'name',
        'jersey_number',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }



// Dentro de la clase Player
public function stats()
{
    // Relación uno a muchos, pero filtrada por el juego actual en el controlador
    return $this->hasMany(Stat::class);
}

public function pitchingStats()
{
    return $this->hasMany(PitcherStat::class);
}

// Cálculo del Average (Promedio de Bateo)
public function getAverageAttribute()
{
    $stats = $this->stats()->selectRaw('SUM(h) as total_h, SUM(vb) as total_vb')->first();

    if (!$stats || $stats->total_vb == 0) return ".000";

    $avg = $stats->total_h / $stats->total_vb;
    return number_format($avg, 3); // Retorna algo como .350
}

// Cálculo de la Efectividad (ERA) para Pitchers
public function getEraAttribute()
{
    $pStats = $this->pitcherStats()->selectRaw('SUM(cl) as total_cl, SUM(ip) as total_ip')->first();

    if (!$pStats || $pStats->total_ip == 0) return "0.00";

    // Fórmula: (Carreras Limpias * 9) / Innings Lanzados
    // Nota: Si es ligas menores/juveniles, cambia el 9 por 7 o 5 según los innings del juego.
    $era = ($pStats->total_cl * 9) / $pStats->total_ip;
    return number_format($era, 2);
}
}
