@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Agregar Nuevo Jugador</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('players.store') }}" method="POST">
                        @csrf

                        {{-- Nombre --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre del Jugador</label>
                            <input type="text" name="name" class="form-control" placeholder="Ej. Lionel Messi" required>
                        </div>

                        {{-- Número de Camiseta --}}
                        <div class="mb-3">
                            <label for="jersey_number" class="form-label">Número de Camiseta</label>
                            <input type="number" name="jersey_number" class="form-control" placeholder="Ej. 10" required>
                        </div>

                        {{-- Selección de Equipo --}}
                        <div class="mb-3">
                            <label for="team_id" class="form-label">Equipo</label>
                            <select name="team_id" class="form-select" required>
                                <option value="" selected disabled>Selecciona un equipo...</option>
                                @foreach ($teams as $team)
                                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <hr>

                        {{-- Botones de Acción --}}
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('players.index') }}" class="btn btn-secondary">
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-success">
                                Guardar Jugador
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
