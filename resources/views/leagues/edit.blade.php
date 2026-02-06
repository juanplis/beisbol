@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Liga</h1>
    <form action="{{ route('leagues.update', $league->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name">Nombre</label>
            <input type="text" name="name" class="form-control" value="{{ $league->name }}" required>
        </div>
        <div class="form-group">
            <label for="country">País</label>
            <input type="text" name="country" class="form-control" value="{{ $league->country }}" required>
        </div>
        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="{{ route('leagues.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
