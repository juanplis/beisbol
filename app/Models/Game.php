<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $table = 'games';

    protected $fillable = [
        'game_number',
        'league_id',
        'category_id',
        'game_date',
        'game_time',
        'field',
        'home_team_id',
        'visitor_team_id',
        'user_id',
    ];

    public function league()
    {
        return $this->belongsTo(League::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

   /* public function homeTeam()
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function visitorTeam()
    {
        return $this->belongsTo(Team::class, 'visitor_team_id');
    }
*/
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected $casts = [
    'game_date' => 'date',
];


// app/Models/Game.php

public function stats()
{
    return $this->hasMany(Stat::class, 'game_id');
}

public function pitchingStats() // Vamos a usar este nombre estándar
{
    return $this->hasMany(PitcherStat::class, 'game_id');
}




////////////////





// Relación con todas las estadísticas del juego
public function playerStats()
{
    return $this->hasMany(PlayerStat::class);
}

public function pitcherStats()
{
    return $this->hasMany(PitcherStat::class);
}

// Relaciones existentes con equipos (basado en tu SQL)
public function homeTeam()
{
    return $this->belongsTo(Team::class, 'home_team_id');
}

public function visitorTeam()
{
    return $this->belongsTo(Team::class, 'visitor_team_id');
}





}
