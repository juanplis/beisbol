@extends('layouts.app')

@section('title', 'Nuevo Equipo')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white p-3">
                <h4 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Registrar Nuevo Equipo</h4>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('teams.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold text-muted small text-uppercase">Nombre del Equipo</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-users text-secondary"></i></span>
                            <input type="text" name="name" id="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Ej: Real Madrid" value="{{ old('name') }}" required>
                        </div>
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label fw-bold text-muted small text-uppercase">Categoría</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-tags text-secondary"></i></span>
                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="" disabled selected>Selecciona una categoría...</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="league_id" class="form-label fw-bold text-muted small text-uppercase">Liga</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-trophy text-secondary"></i></span>
                            <select name="league_id" id="league_id" class="form-select" required>
                                <option value="" disabled selected>Selecciona una liga...</option>
                                @foreach ($leagues as $league)
                                    <option value="{{ $league->id }}" {{ old('league_id') == $league->id ? 'selected' : '' }}>
                                        {{ $league->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success rounded-pill py-2 fw-bold shadow-sm">
                            <i class="fas fa-save me-2"></i> Guardar Equipo
                        </button>
                        <a href="{{ route('teams.index') }}" class="btn btn-link text-decoration-none text-muted">
                            Cancelar y volver
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
