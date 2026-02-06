@extends('layouts.app')

@section('title', 'Detalle del Partido')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 overflow-hidden">
            <div class="card-header bg-dark text-white text-center py-4">
                <h5 class="text-uppercase fw-light mb-1">Información del Encuentro</h5>
                <h3 class="fw-bold mb-0">Partido #{{ $game->id }}</h3>
            </div>

            <div class="card-body p-5">
                <div class="row align-items-center text-center mb-5">
                    <div class="col-md-5">
                        <div class="p-3 bg-light rounded-3 shadow-sm border-top border-primary border-4">
                            <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                            <h4 class="fw-bold mb-1">{{ $game->homeTeam->name ?? 'Equipo Local' }}</h4>
                            <span class="badge bg-primary px-3">LOCAL</span>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <h2 class="fw-black text-muted">VS</h2>
                    </div>

                    <div class="col-md-5">
                        <div class="p-3 bg-light rounded-3 shadow-sm border-top border-danger border-4">
                            <i class="fas fa-shield-alt fa-3x text-danger mb-3"></i>
                            <h4 class="fw-bold mb-1">{{ $game->visitorTeam->name ?? 'Equipo Visitante' }}</h4>
                            <span class="badge bg-danger px-3">VISITANTE</span>
                        </div>
                    </div>
                </div>

                <div class="row text-center mb-4">
                    <div class="col-6 border-end">
                        <p class="text-muted small text-uppercase fw-bold mb-0">Fecha</p>
                        <h5 class="text-dark"><i class="far fa-calendar-alt text-primary me-2"></i>{{ $game->game_date }}</h5>
                    </div>
                    <div class="col-6">
                        <p class="text-muted small text-uppercase fw-bold mb-0">Hora de inicio</p>
                        <h5 class="text-dark"><i class="far fa-clock text-primary me-2"></i>{{ $game->game_time }}</h5>
                    </div>
                </div>

                <hr class="my-4 opacity-25">

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('games.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="fas fa-chevron-left me-2"></i>Volver al listado
                    </a>

                    <div class="btn-group">
                        <a href="{{ route('games.edit', $game->id) }}" class="btn btn-warning rounded-pill px-4 me-2 shadow-sm">
                            <i class="fas fa-edit me-1"></i> Editar
                        </a>

                        <form action="{{ route('games.destroy', $game->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este partido?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger rounded-pill px-4 shadow-sm">
                                <i class="fas fa-trash me-1"></i> Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
