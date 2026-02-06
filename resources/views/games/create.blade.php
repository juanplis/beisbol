@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow border-0">
        <div class="card-header bg-dark text-white p-3">
            <h4 class="mb-0"><i class="fas fa-baseball-ball me-2"></i>Programar Nuevo Encuentro</h4>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('games.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small">NÚMERO DE JUEGO</label>
                        <input type="number" name="game_number" class="form-control" value="{{ old('game_number') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small">LIGA</label>
                        <select name="league_id" class="form-select" required>
                            <option value="">Seleccionar...</option>
                            @foreach($leagues as $league)
                                <option value="{{ $league->id }}">{{ $league->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small">CATEGORÍA</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Seleccionar...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small">FECHA</label>
                        <input type="date" name="game_date" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small">HORA</label>
                        <input type="time" name="game_time" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small">ESTADIO / CAMPO</label>
                        <input type="text" name="field" class="form-control" placeholder="Ej: Estadio Central" required>
                    </div>
                </div>

                <hr class="my-4">

                <div class="row align-items-center text-center">
                    <div class="col-md-5">
                        <label class="form-label fw-bold text-primary">EQUIPO LOCAL</label>
                        <select name="home_team_id" id="home_team_id" class="form-select form-select-lg border-primary" required onchange="evitarDuplicado()">
                            <option value="">-- Seleccionar --</option>
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}">{{ $team->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <h3 class="mt-4 text-muted">VS</h3>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-bold text-danger">EQUIPO VISITANTE</label>
                        <select name="visitor_team_id" id="visitor_team_id" class="form-select form-select-lg border-danger" required onchange="evitarDuplicado()">
                            <option value="">-- Seleccionar --</option>
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}">{{ $team->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-5 text-end">
                    <a href="{{ route('games.index') }}" class="btn btn-secondary px-4">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-5">Crear Partido</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function evitarDuplicado() {
        const local = document.getElementById('home_team_id');
        const visitante = document.getElementById('visitor_team_id');

        if (local.value && visitante.value && local.value === visitante.value) {
            alert("Un equipo no puede jugar contra sí mismo. Por favor, elige otro equipo.");
            visitante.value = "";
        }
    }
</script>
@endsection`
