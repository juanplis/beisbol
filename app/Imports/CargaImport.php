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
                    'game_id'   => $game->id,
                    'player_id' => $player->id,
                    'pos'       => $row['POS'] ?? null,
                    'action'    => 'batting',
                    'vb'        => $row['VB'] ?? 0,
                    'ca'        => $row['CA'] ?? 0,
                    'h'         => $row['H'] ?? 0,
                    '2h'        => $row['2H'] ?? 0, // En tu DB es '2h' según tu lista
                    '3h'        => $row['3H'] ?? 0, // En tu DB es '3h' según tu lista
                    'hr'        => $row['HR'] ?? 0,
                    'ba'        => $row['BA'] ?? 0,
                    'ci'        => $row['CI'] ?? 0,
                    'bb'        => $row['BB'] ?? 0,
                    'gp'        => $row['GP'] ?? 0,
                    'sf'        => $row['SF'] ?? 0,
                    'k'         => $row['K'] ?? 0,
                    'br'        => $row['BR'] ?? 0,
                    'al'        => $row['AL'] ?? 0,
                    'ij'        => $row['IJ'] ?? 0,
                    'ja'        => $row['JA'] ?? 0,
                    'alj'       => $row['ALJ'] ?? 0,
                    'jersey_number' => $row['N°'] ?? null,

                    // Mapeo de Innings: Excel '2' -> DB 'in2'
                    '2' => $row['2'] ?? 0,  'e2' => $row['E2'] ?? 0,
                    '3' => $row['3'] ?? 0,  'e3' => $row['E3'] ?? 0,
                    '4' => $row['4'] ?? 0,  'e4' => $row['E4'] ?? 0,
                    '5' => $row['5'] ?? 0,  'e5' => $row['E5'] ?? 0,
                    '6' => $row['6'] ?? 0,  'e6' => $row['E6'] ?? 0,
                    '7' => $row['7'] ?? 0,  'e7' => $row['E7'] ?? 0,
                    '8' => $row['8'] ?? 0,  'e8' => $row['E8'] ?? 0,
                    '9' => $row['9'] ?? 0,  'e9' => $row['E9'] ?? 0,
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
                'al' => $row['AL'],
                'lan' => $row['LAN']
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
