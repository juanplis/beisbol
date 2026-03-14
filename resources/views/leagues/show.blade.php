@extends('layouts.app')

@section('title', 'Detalle de la Liga')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-info text-white py-3">
                <h4 class="mb-0"><i class="fas fa-search me-2"></i> Información de la Liga</h4>
            </div>
            <div class="card-body p-4">
                <div class="row mb-4">
                    <div class="col-sm-4 text-muted fw-bold text-uppercase small">ID del Registro</div>
                    <div class="col-sm-8 text-dark">#{{ $league->id }}</div>
                </div>

                <div class="row mb-4">
                    <div class="col-sm-4 text-muted fw-bold text-uppercase small">Nombre de la Liga</div>
                    <div class="col-sm-8 h4 text-primary">{{ $league->name }}</div>
                </div>

                <div class="row mb-4">
                    <div class="col-sm-4 text-muted fw-bold text-uppercase small">País Sede</div>
                    <div class="col-sm-8">
                        <span class="badge bg-light text-dark border px-3 py-2">
                            <i class="fas fa-flag me-2 text-danger"></i>{{ $league->country }}
                        </span>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <a href="{{ route('leagues.index') }}" class="btn btn-secondary rounded-pill px-4">
                        <i class="fas fa-arrow-left me-2"></i>Volver
                    </a>

                    <div>
                        <a href="{{ route('leagues.edit', $league->id) }}" class="btn btn-warning rounded-pill px-4 text-white">
                            <i class="fas fa-edit me-2"></i>Editar
                        </a>

                        <form action="{{ route('leagues.destroy', $league->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar esta liga?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger rounded-pill px-4">
                                <i class="fas fa-trash me-2"></i>Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
