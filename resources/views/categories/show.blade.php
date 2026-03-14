@extends('layouts.app')

@section('title', 'Detalle de Categoría')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-info text-white py-3">
                    <h1 class="h5 mb-0"><i class="fas fa-info-circle me-2"></i>Ficha de la Categoría</h1>
                </div>
                <div class="card-body p-4">
                    <div class="row mb-4">
                        <div class="col-sm-6">
                            <small class="text-muted d-block text-uppercase fw-bold">Nombre</small>
                            <span class="h4 text-primary fw-bold">{{ $category->name }}</span>
                        </div>
                        <div class="col-sm-6 text-sm-end">
                            <small class="text-muted d-block text-uppercase fw-bold">ID Registro</small>
                            <span class="badge bg-light text-dark border">#{{ $category->id }}</span>
                        </div>
                    </div>

                    <div class="p-3 bg-light rounded-3 mb-4 border-start border-4 border-info">
                        <small class="text-muted d-block text-uppercase fw-bold">Pertenece a la Liga:</small>
                        <span class="h5 mb-0 text-dark">
                            <i class="fas fa-trophy text-warning me-2"></i>{{ $category->league->name ?? 'Sin Liga Asignada' }}
                        </span>
                    </div>

                    <div class="row text-center bg-white border rounded py-3 mb-4">
                        <div class="col-4 border-end">
                            <small class="text-muted d-block">Edad Mínima</small>
                            <span class="fw-bold fs-5">{{ $category->age_min ?? 'N/A' }}</span>
                        </div>
                        <div class="col-4 border-end">
                            <small class="text-muted d-block">Edad Máxima</small>
                            <span class="fw-bold fs-5">{{ $category->age_max ?? 'N/A' }}</span>
                        </div>
                        <div class="col-4">
                            <small class="text-muted d-block">Innings</small>
                            <span class="fw-bold fs-5">{{ $category->innings_standard ?? 'N/A' }}</span>
                        </div>
                    </div>

                    <hr class="my-4 opacity-25">

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="fas fa-arrow-left me-2"></i>Volver
                        </a>

                        <div class="btn-group">
                            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning rounded-pill px-4 me-2">
                                <i class="fas fa-edit me-1"></i> Editar
                            </a>

                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta categoría?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger rounded-pill px-4">
                                    <i class="fas fa-trash-alt me-1"></i> Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
