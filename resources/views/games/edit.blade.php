@extends('layouts.app')

@section('title', 'Editar Partido')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-warning text-dark p-3">
                <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Modificar Partido #{{ $game->id }}</h4>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('games.update', $game->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="game_date" class="form-label fw-bold text-muted small text-uppercase">Fecha del Partido</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-calendar text-secondary"></i></span>
                                <input type="date" name="game_date" id="game_date"
                                       class="form-control" value="{{ old('game_date', $game->game_date) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="game_time" class="form-label fw-bold text-muted small text-uppercase">Hora de Inicio</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-clock text-secondary"></i></span>
                                <input type="time" name="game_time" id="game_time"
                                       class="form-control" value="{{ old('game_time', $game->game_time) }}" required>
                            </div>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25 mb-4">

                    <div class="row mb-4 align-items-center">
                        <div class="col-md-5">
                            <label for="home_team_id" class="form-label fw-bold text-muted small text-uppercase text-center d-block">Equipo Local</label>
                            <select name="home_team_id" id="home_team_id" class="form-select form-select-lg border-warning shadow-sm" required>
                                @foreach ($teams as $team)
                                    <option value="{{ $team->id }}" {{ (old('home_team_id', $game->home_team_id) == $team->id) ? 'selected' : '' }}>
                                        {{ $team->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 text-center mt-4">
                            <span class="badge bg-dark rounded-circle p-3 shadow-sm">VS</span>
                        </div>

                        <div class="col-md-5">
                            <label for="visitor_team_id" class="form-label fw-bold text-muted small text-uppercase text-center d-block">Equipo Visitante</label>
                            <select name="visitor_team_id" id="visitor_team_id" class="form-select form-select-lg border-warning shadow-sm" required>
                                @foreach ($teams as $team)
                                    <option value="{{ $team->id }}" {{ (old('visitor_team_id', $game->visitor_team_id) == $team->id) ? 'selected' : '' }}>
                                        {{ $team->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5">
                        <a href="{{ route('games.index') }}" class="btn btn-light px-4 rounded-pill">Descartar Cambios</a>
                        <button type="submit" class="btn btn-warning px-5 rounded-pill shadow fw-bold">
                            <i class="fas fa-sync-alt me-2"></i>Actualizar Partido
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
