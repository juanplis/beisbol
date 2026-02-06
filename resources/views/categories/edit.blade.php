@extends('layouts.app')

@section('title', 'Editar Categoría')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center py-3">
                    <h1 class="h5 mb-0 fw-bold"><i class="fas fa-edit me-2"></i>Editar Categoría: {{ $category->name }}</h1>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Nombre de la Categoría</label>
                            <input type="text" name="name" id="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $category->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="league_id" class="form-label fw-bold">Liga Asociada</label>
                            <select name="league_id" id="league_id" class="form-select @error('league_id') is-invalid @enderror" required>
                                @foreach($leagues as $league)
                                    <option value="{{ $league->id }}"
                                        {{ (old('league_id', $category->league_id) == $league->id) ? 'selected' : '' }}>
                                        {{ $league->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('league_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="age_min" class="form-label fw-bold">Edad Mínima</label>
                                <input type="number" name="age_min" id="age_min" class="form-control"
                                       value="{{ old('age_min', $category->age_min) }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="age_max" class="form-label fw-bold">Edad Máxima</label>
                                <input type="number" name="age_max" id="age_max" class="form-control"
                                       value="{{ old('age_max', $category->age_max) }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="innings_standard" class="form-label fw-bold">Innings</label>
                                <input type="number" name="innings_standard" id="innings_standard" class="form-control"
                                       value="{{ old('innings_standard', $category->innings_standard) }}">
                            </div>
                        </div>

                        <hr class="my-4 opacity-25">

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg rounded-pill shadow-sm fw-bold">
                                <i class="fas fa-sync-alt me-2"></i>Actualizar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
