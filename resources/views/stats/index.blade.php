@extends('layouts.app')

@push('css')
<style>
  
</style>
@endpush

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #000; font-weight: bold;">📊 Estadísticas Generales de Bateo</h2>

        <form action="{{ route('stats.index') }}" method="GET" class="form-inline">
            <div class="input-group shadow-sm">
                <input type="text" name="search" class="form-control" placeholder="Buscar jugador..." value="{{ request('search') }}">
                <div class="input-group-append">
                    <button class="btn btn-dark" type="submit">🔍</button>
                </div>
            </div>
        </form>
    </div>

    <div class="table-responsive shadow-sm rounded border">
        <table class="table table-striped table-hover bg-white mb-0">
            <thead class="thead-dark">
                <tr>
                    <th>Jugador</th>
                    <th>Equipo</th>
                    <th class="text-center">VB</th>
                    <th class="text-center">H</th>
                    <th class="text-center">HR</th>
                    <th class="text-center">CI</th>
                    <th class="text-center">AVG</th>
                </tr>
            </thead>
            <tbody>
                @forelse($players as $player)
                <tr>
                    <td><strong>{{ $player->name }}</strong></td>
                    <td>
                        {{-- Usamos la clase personalizada para asegurar el negro --}}
                        <span class="badge-black-text">
                            {{ $player->team->name ?? 'S/E' }}
                        </span>
                    </td>
                    <td class="text-center">{{ $player->total_vb }}</td>
                    <td class="text-center">{{ $player->total_h }}</td>
                    <td class="text-center">{{ $player->total_hr }}</td>
                    <td class="text-center">{{ $player->total_ci }}</td>
                    <td class="text-center">
                        <strong class="text-dark">{{ number_format($player->avg_score, 3) }}</strong>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">No se encontraron estadísticas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $players->appends(['search' => request('search')])->links() }}
    </div>
</div>
@endsection
