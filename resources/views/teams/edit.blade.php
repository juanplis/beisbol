@extends('layouts.app')

@section('title', 'Editar Equipo')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header bg-warning text-dark p-3">
                <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Editar Equipo: {{ $team->name }}</h4>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('teams.update', $team->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold text-muted small text-uppercase">Nombre del Equipo</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-users text-secondary"></i></span>
                            <input type="text" name="name" id="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $team->name) }}" required>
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
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $team->category_id) == $category->id ? 'selected' : '' }}>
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
                                @foreach ($leagues as $league)
                                    <option value="{{ $league->id }}"
                                        {{ old('league_id', $team->league_id) == $league->id ? 'selected' : '' }}>
                                        {{ $league->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('teams.index') }}" class="btn btn-light rounded-pill px-4">Cancelar</a>
                        <button type="submit" class="btn btn-warning rounded-pill px-5 fw-bold shadow-sm">
                            <i class="fas fa-sync-alt me-2"></i> Actualizar Equipo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
