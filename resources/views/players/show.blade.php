@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Jugador: {{ $player->name }}</h1>

    <p>ID: {{ $player->id }}</p>
    <p>Número de Camiseta: {{ $player->jersey_number }}</p>
    <p>Equipo: {{ $player->team->name }}</p>

    <div class="mt-4">
        {{-- Botón Editar --}}
        <a href="{{ route('players.edit', $player->id) }}" class="btn btn-warning">
            Editar
        </a>

        {{-- Formulario para Eliminar --}}
        <form action="{{ route('players.destroy', $player->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')">
                Eliminar
            </button>
        </form>

        {{-- Botón Volver --}}
        <a href="{{ route('players.index') }}" class="btn btn-secondary">
            Volver
        </a>
    </div>
</div>
@endsection
