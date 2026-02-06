@extends('layouts.app')

@section('title', 'Listado de Equipos')

@section('content')
<div class="container py-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h1 class="fw-bold text-dark mb-0">Equipos Registrados</h1>
            <p class="text-muted small">Administra los clubes, sus categorías y ligas correspondientes.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="{{ route('teams.create') }}" class="btn btn-primary shadow-sm rounded-pill px-4">
                <i class="fas fa-plus-circle me-2"></i> Nuevo Equipo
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
                            <th class="py-3 text-muted small text-uppercase">Equipo</th>
                            <th class="py-3 text-muted small text-uppercase">Categoría</th>
                            <th class="py-3 text-muted small text-uppercase">Liga</th>
                            <th class="py-3 text-center text-muted small text-uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($teams as $team)
                            <tr>
                                <td class="ps-4 text-muted small">#{{ $team->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                            <i class="fas fa-shield-alt small"></i>
                                        </div>
                                        <span class="fw-bold text-dark">{{ $team->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-3 py-2">
                                        {{ $team->category->name ?? 'Sin categoría' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-primary fw-medium">
                                        <i class="fas fa-trophy me-1 small"></i> {{ $team->league->name ?? 'Independiente' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="{{ route('teams.show', $team->id) }}" class="btn btn-sm btn-outline-info" title="Ver Detalle">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('teams.edit', $team->id) }}" class="btn btn-sm btn-outline-warning" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('teams.destroy', $team->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este equipo?')">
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
                                <td colspan="5" class="text-center py-5 text-muted">
                                    No hay equipos registrados todavía.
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
