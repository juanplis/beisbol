@extends('layouts.app')

@section('title', 'Perfil del Equipo')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
            <div class="card-header bg-primary py-4 text-center">
                <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm mb-3" style="width: 80px; height: 80px;">
                    <i class="fas fa-shield-alt fa-3x text-primary"></i>
                </div>
                <h2 class="text-white fw-bold mb-0">{{ $team->name }}</h2>
                <p class="text-white-50 mb-0">ID de Registro: #{{ $team->id }}</p>
            </div>

            <div class="card-body p-4">
                <div class="row text-center">
                    <div class="col-6 border-end">
                        <label class="text-muted small text-uppercase fw-bold d-block">Categoría</label>
                        <span class="fs-5 fw-bold text-dark">
                            <i class="fas fa-tags text-primary me-2"></i>{{ $team->category->name ?? 'N/A' }}
                        </span>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small text-uppercase fw-bold d-block">Liga Actual</label>
                        <span class="fs-5 fw-bold text-dark">
                            <i class="fas fa-trophy text-warning me-2"></i>{{ $team->league->name ?? 'N/A' }}
                        </span>
                    </div>
                </div>

                <hr class="my-4 opacity-25">

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('teams.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="fas fa-arrow-left me-2"></i> Volver
                    </a>

                    <div class="btn-group">
                        <a href="{{ route('teams.edit', $team->id) }}" class="btn btn-warning rounded-pill px-4 me-2 shadow-sm">
                            <i class="fas fa-edit me-1"></i> Editar Perfil
                        </a>

                        <form action="{{ route('teams.destroy', $team->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este equipo y todos sus registros?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger rounded-pill px-4 shadow-sm">
                                <i class="fas fa-trash-alt me-1"></i> Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-light border-0 py-3 text-center">
                <small class="text-muted italic">Última actualización: {{ $team->updated_at->format('d/m/Y H:i') }}</small>
            </div>
        </div>
    </div>
</div>
@endsection
