@extends('layouts.app')

@section('title', 'Lista de Ligas')

@section('content')
<div class="container py-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h1 class="fw-bold text-dark mb-0">Ligas</h1>
            <p class="text-muted small">Explora y gestiona las ligas deportivas registradas.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="{{ route('leagues.create') }}" class="btn btn-primary shadow-sm rounded-pill px-4">
                <i class="fas fa-plus-circle me-2"></i> Agregar Nueva Liga
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small text-uppercase">ID</th>
                            <th class="py-3 text-muted small text-uppercase">Nombre</th>
                            <th class="py-3 text-muted small text-uppercase">País</th>
                            <th class="py-3 text-center text-muted small text-uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($leagues as $league)
                            <tr>
                                <td class="ps-4 text-muted fw-bold">#{{ $league->id }}</td>
                                <td>
                                    <span class="text-dark fw-bold">{{ $league->name }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-secondary border px-3 py-2">
                                        <i class="fas fa-flag me-1"></i> {{ $league->country }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group shadow-sm">
                                        <a href="{{ route('leagues.show', $league->id) }}" class="btn btn-white btn-sm text-info" title="Ver Detalles">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('leagues.edit', $league->id) }}" class="btn btn-white btn-sm text-warning" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('leagues.destroy', $league->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar esta liga?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-white btn-sm text-danger" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <p class="text-muted mb-0">No hay ligas registradas en el sistema.</p>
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
