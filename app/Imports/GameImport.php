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
use Illuminate\Support\Facades\Auth;

class GameImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // 1. Limpiar datos básicos
        $ligaNombre = trim($row['liga'] ?? '');
        if (empty($ligaNombre)) return null;

        // 2. Liga y Categoría
        $league = League::firstOrCreate(['name' => $ligaNombre]);

        $category = Category::firstOrCreate([
            'name' => trim($row['categoria'] ?? 'General'),
            'league_id' => $league->id
        ]);

        // 3. Equipo
        $team = Team::firstOrCreate([
            'name'        => trim($row['equipo'] ?? 'Sin Equipo'),
            'category_id' => $category->id,
            'league_id'   => $league->id
        ]);

        // 4. Juego
        $game = Game::firstOrCreate([
            'game_number' => $row['juego_n'] ?? 0,
            'league_id'   => $league->id,
            'category_id' => $category->id,
            'game_date'   => $this->transformDate($row['fecha'] ?? null),
        ], [
            'game_time'       => $row['hora'] ?? '00:00',
            'field'           => $row['campo'] ?? 'S/N',
            'user_id'         => Auth::id() ?? 1,
            'home_team_id'    => $team->id,
            'visitor_team_id' => $team->id,
        ]);

        // 5. Jugador
        $player = Player::firstOrCreate([
            'name'    => trim($row['jugador'] ?? 'Anonimo'),
            'team_id' => $team->id,
        ], [
            'jersey_number' => $row['n'] ?? 0,
        ]);

        // 6. Estadísticas de Bateo (Ajuste de nombres de columnas)
$stat = Stat::firstOrNew([
    'game_id'   => $game->id,
    'player_id' => $player->id,
    'action'    => 'batting',
]);

$stat->vb += ($row['vb'] ?? 0);
$stat->ca += ($row['ca'] ?? 0);
$stat->h  += ($row['h'] ?? 0);

// PRUEBA CAMBIANDO h2 POR EL NOMBRE REAL.
// Si en tu DB se llama '2h', se escribe así:
$stat->{'2h'} += ($row['2h'] ?? 0);
$stat->{'3h'} += ($row['3h'] ?? 0);

$stat->hr += ($row['hr'] ?? 0);
$stat->ci += ($row['ci'] ?? 0);
$stat->bb += ($row['bb'] ?? 0);
$stat->gp += ($row['gp'] ?? 0);
$stat->sf += ($row['sf'] ?? 0);
$stat->k  += ($row['k'] ?? 0);
$stat->save();

        // 7. Estadísticas de Lanzador (Lógica de SUMA ACUMULATIVA)
        if (!empty($row['ip'])) {
            $pStat = PitcherStat::firstOrNew([
                'game_id'   => $game->id,
                'player_id' => $player->id,
            ]);

            $pStat->d   = $row['d'] ?? $pStat->d; // W/L/S se mantiene el del Excel
            $pStat->ip  += ($row['ip'] ?? 0);
            $pStat->vb  += ($row['vb_2'] ?? 0);
            $pStat->h   += ($row['h_2'] ?? 0);
            $pStat->k   += ($row['k_2'] ?? 0);
            $pStat->bb  += ($row['bb_2'] ?? 0);
            $pStat->cp  += ($row['cp'] ?? 0);
            $pStat->cl  += ($row['cl'] ?? 0);
            $pStat->lan += ($row['lan'] ?? 0);
            $pStat->save();
        }

        return null;
    }

    private function transformDate($value)
    {
        if (empty($value)) return Carbon::now();
        try {
            if (is_numeric($value)) {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value);
            }
            return Carbon::createFromFormat('d/m/Y', $value);
        } catch (\Exception $e) {
            return Carbon::now();
        }
    }
}
