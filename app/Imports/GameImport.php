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
            // Maatwebsite lee "N°" como "n" o "n_o"
            'jersey_number' => $row['n'] ?? $row['n_o'] ?? 0,
        ]);

        // 6. Estadísticas de Bateo y Fildeo
        $stat = Stat::firstOrNew([
            'game_id'   => $game->id,
            'player_id' => $player->id,
            'action'    => 'batting',
        ]);

        // Campos básicos
        $stat->pos = $row['pos'] ?? $stat->pos;
        $stat->vb += ($row['vb'] ?? 0);
        $stat->ca += ($row['ca'] ?? 0);
        $stat->h  += ($row['h'] ?? 0);

        // Campos que empiezan con número en la DB
        $stat->{'2h'} += ($row['2h'] ?? 0);
        $stat->{'3h'} += ($row['3h'] ?? 0);

        $stat->hr += ($row['hr'] ?? 0);
        $stat->ba = ($row['ba'] ?? 0); // Promedio suele ser valor fijo por fila
        $stat->ci += ($row['ci'] ?? 0);
        $stat->bb += ($row['bb'] ?? 0);
        $stat->gp += ($row['gp'] ?? 0);
        $stat->sf += ($row['sf'] ?? 0);
        $stat->k  += ($row['k'] ?? 0);
        $stat->br += ($row['br'] ?? 0);
        $stat->al += ($row['al'] ?? 0);
        $stat->ij += ($row['ij'] ?? 0);
        $stat->ja += ($row['ja'] ?? 0);
        $stat->alj += ($row['alj'] ?? 0);
        $stat->jersey_number = $row['n'] ?? $row['n_o'] ?? $stat->jersey_number;

        // Mapeo de Innings (Excel '2' -> DB 'in2')
        $stat->in2 += ($row['2'] ?? 0);  $stat->e2 += ($row['e2'] ?? 0);
        $stat->in3 += ($row['3'] ?? 0);  $stat->e3 += ($row['e3'] ?? 0);
        $stat->in4 += ($row['4'] ?? 0);  $stat->e4 += ($row['e4'] ?? 0);
        $stat->in5 += ($row['5'] ?? 0);  $stat->e5 += ($row['e5'] ?? 0);
        $stat->in6 += ($row['6'] ?? 0);  $stat->e6 += ($row['e6'] ?? 0);
        $stat->in7 += ($row['7'] ?? 0);  $stat->e7 += ($row['e7'] ?? 0);
        $stat->in8 += ($row['8'] ?? 0);  $stat->e8 += ($row['e8'] ?? 0);
        $stat->in9 += ($row['9'] ?? 0);  $stat->e9 += ($row['e9'] ?? 0);

        $stat->save();

        // 7. Estadísticas de Lanzador
        // Se activa si hay entradas lanzadas (IP) o Decisión (D)
        if (!empty($row['ip']) || !empty($row['d'])) {
            $pStat = PitcherStat::firstOrNew([
                'game_id'   => $game->id,
                'player_id' => $player->id,
            ]);

            $pStat->d   = $row['d'] ?? $pStat->d;
            $pStat->ip  += ($row['ip'] ?? 0);
            $pStat->vb  += ($row['vb'] ?? 0);
            $pStat->h   += ($row['h'] ?? 0);
            $pStat->k   += ($row['k'] ?? 0);
            $pStat->bb  += ($row['bb'] ?? 0);
            $pStat->gp  += ($row['gp'] ?? 0);
            $pStat->sf  += ($row['sf'] ?? 0);
            $pStat->cp  += ($row['cp'] ?? 0);
            $pStat->cl  += ($row['cl'] ?? 0);
            $pStat->al  += ($row['al'] ?? 0);
            $pStat->lan += ($row['lan'] ?? 0);

            // Si el excel tiene 2H y 3H para pitchers:
            $pStat->h2  += ($row['2h'] ?? 0);
            $pStat->h3  += ($row['3h'] ?? 0);
            $pStat->hr  += ($row['hr'] ?? 0);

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
