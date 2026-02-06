@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Jugadores</h1>
        <a href="{{ route('players.create') }}" class="btn btn-primary">
            + Agregar Jugador
        </a>
    </div>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Número de Camiseta</th>
                <th>Equipo</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($players as $player)
                <tr>
                    <td>{{ $player->id }}</td>
                    <td>{{ $player->name }}</td>
                    <td>{{ $player->jersey_number }}</td>
                    <td>{{ $player->team->name }}</td>
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            {{-- Ver --}}
                            <a href="{{ route('players.show', $player->id) }}" class="btn btn-sm btn-info text-white">
                                Ver
                            </a>

                            {{-- Editar --}}
                            <a href="{{ route('players.edit', $player->id) }}" class="btn btn-sm btn-warning">
                                Editar
                            </a>

                            {{-- Eliminar --}}
                            <form action="{{ route('players.destroy', $player->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que quieres eliminar a este jugador?')">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
