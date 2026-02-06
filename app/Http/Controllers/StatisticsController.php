<?php
namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    public function index()
    {
        // Consultamos y sumamos directamente en la base de datos
        $players = Player::with('team')
            ->join('stats', 'players.id', '=', 'stats.player_id')
            ->select(
                'players.id',
                'players.name',
                'players.team_id',
                DB::raw('SUM(stats.vb) as total_vb'),
                DB::raw('SUM(stats.h) as total_h'),
                DB::raw('SUM(stats.hr) as total_hr'),
                DB::raw('SUM(stats.ci) as total_ci'),
                // Calculamos el AVG directamente en SQL para poder ordenar
                DB::raw('IF(SUM(stats.vb) > 0, SUM(stats.h) / SUM(stats.vb), 0) as avg_score')
            )
            ->groupBy('players.id', 'players.name', 'players.team_id')
            ->orderBy('avg_score', 'desc')
            ->paginate(15); // Ahora sí funciona el paginate

        return view('stats.index', compact('players'));
    }
}
