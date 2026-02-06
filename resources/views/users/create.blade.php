@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">Agregar Nuevo Usuario</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf

                        {{-- Nombre del Usuario --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre</label>
                            <input type="text" name="name" class="form-control" placeholder="Nombre completo" required>
                        </div>

                        {{-- Correo Electrónico --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="correo@ejemplo.com" required>
                        </div>

                        {{-- Selección de Rol --}}
                        <div class="mb-3">
                            <label for="role" class="form-label">Rol del Usuario</label>
                            <select name="role" class="form-select" required>
                                <option value="" selected disabled>Selecciona un rol...</option>
                                <option value="admin">Administrador</option>
                                <option value="user">Usuario Estándar</option>
                            </select>
                        </div>

                        <hr>

                        {{-- Botones de Acción --}}
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Guardar Usuario
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
