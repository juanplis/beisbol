@extends('layouts.app')

@section('title', 'Listado de Partidos')

@section('content')
<div class="container py-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h1 class="fw-bold text-dark mb-0">Calendario de Partidos</h1>
            <p class="text-muted small">Gestiona los próximos encuentros y resultados.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="{{ route('games.create') }}" class="btn btn-primary shadow-sm rounded-pill px-4">
                <i class="fas fa-calendar-plus me-2"></i> Programar Partido
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small text-uppercase">ID</th>
                            <th class="py-3 text-muted small text-uppercase">Fecha y Hora</th>
                            <th class="py-3 text-muted small text-uppercase text-center">Encuentro (Local vs Visitante)</th>
                            <th class="py-3 text-center text-muted small text-uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($games as $game)
                            <tr>
                                <td class="ps-4 text-muted small">#{{ $game->id }}</td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-dark"><i class="far fa-calendar-alt me-1 text-primary"></i> {{ $game->game_date }}</span>
                                        <span class="text-muted small"><i class="far fa-clock me-1"></i> {{ $game->game_time }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center">
                                        <span class="fw-bold text-end" style="min-width: 120px;">{{ $game->homeTeam->name ?? 'N/A' }}</span>
                                        <span class="badge bg-danger mx-3 px-3 py-2">VS</span>
                                        <span class="fw-bold text-start" style="min-width: 120px;">{{ $game->visitorTeam->name ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="{{ route('games.show', $game->id) }}" class="btn btn-sm btn-outline-info" title="Ver Detalle">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('games.edit', $game->id) }}" class="btn btn-sm btn-outline-warning" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('games.destroy', $game->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este partido?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="fas fa-mitten fa-3x mb-3 d-block"></i>
                                    No hay partidos programados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
