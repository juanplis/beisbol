@extends('layouts.app')

@section('title', 'Agregar Nueva Liga')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white p-3">
                <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Nueva Liga</h4>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('leagues.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold text-muted small text-uppercase">Nombre de la Liga</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-trophy text-secondary"></i></span>
                            <input type="text" name="name" id="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Ej: Premier League" value="{{ old('name') }}" required>
                        </div>
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="country" class="form-label fw-bold text-muted small text-uppercase">País</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-globe-americas text-secondary"></i></span>
                            <input type="text" name="country" id="country"
                                   class="form-control @error('country') is-invalid @enderror"
                                   placeholder="Ej: Inglaterra" value="{{ old('country') }}" required>
                        </div>
                        @error('country')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary rounded-pill py-2 fw-bold shadow-sm">
                            <i class="fas fa-save me-2"></i> Guardar Liga
                        </button>
                        <a href="{{ route('leagues.index') }}" class="btn btn-link text-decoration-none text-muted">
                            Cancelar y volver
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
