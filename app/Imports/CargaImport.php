<?php

namespace App\Imports;

use App\Models\Game;
use App\Models\Player;
use App\Models\Stat;
use App\Models\PitcherStat;
use App\Models\League;
use App\Models\Category;
use App\Models\Team;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class CargaImport extends Model
{
    public function model(array $row)
    {
        // Crear o encontrar la liga y la categoría
        $league = League::firstOrCreate(['name' => $row['LIGA']]);
        $category = Category::firstOrCreate(['name' => $row['CATEGORIA'], 'league_id' => $league->id]);

        // Crear el juego
        $game = Game::create([
            'game_number' => $row['JUEGO N°'],
            'league_id' => $league->id,
            'category_id' => $category->id,
            'game_date' => Carbon::createFromFormat('d/m/Y', $row['FECHA']),
            'game_time' => $row['HORA'],
            'field' => $row['CAMPO'],
        ]);

        // Procesar el jugador
        $player = Player::firstOrCreate([
            'name' => $row['JUGADOR'],
            'jersey_number' => $row['N°'],
            'team_id' => $this->getTeamId($row['EQUIPO']),
        ]);

        // Crear estadísticas del jugador
        Stat::create([
            'game_id' => $game->id,
            'player_id' => $player->id,
            'action' => 'batting',
            'vb' => $row['VB'],
            'ca' => $row['CA'],
            'h' => $row['H'],
            'h2' => $row['2H'],
            'h3' => $row['3H'],
            'hr' => $row['HR'],
            'ci' => $row['CI'],
            'bb' => $row['BB'],
            'gp' => $row['GP'],
            'sf' => $row['SF'],
            'k' => $row['K'],
        ]);

        // Si hay estadísticas de lanzadores, procesarlas también
        if (isset($row['D'])) {
            PitcherStat::create([
                'game_id' => $game->id,
                'player_id' => $player->id,
                'd' => $row['D'],
                'ip' => $row['IP'],
                'vb' => $row['VB'],
                'h' => $row['H'],
                'h2' => $row['2H'],
                'h3' => $row['3H'],
                'hr' => $row['HR'],
                'cp' => $row['CP'],
                'cl' => $row['CL'],
                'k' => $row['K'],
                'bb' => $row['BB'],
                'gp' => $row['GP'],
                'sf' => $row['SF'],
                'bk' => $row['BK'],
                'lan' => $row['LAN'],
            ]);
        }
    }

    private function getTeamId($teamName)
    {
        // Obtener el ID del equipo basado en el nombre
        $team = Team::firstOrCreate(['name' => $teamName]);
        return $team->id;
    }
}
