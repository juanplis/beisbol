@extends('layouts.app')

@section('title', 'Carga Masiva de Datos')

@section('content')
<div class="container py-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h1 class="fw-bold text-dark mb-0">Carga Masiva de Datos</h1>
            <p class="text-muted small">Sube un archivo CSV para importar datos.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body">
         <form action="{{ route('bulk-upload') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label for="file">Seleccionar archivo Excel:</label>
        <input type="file" name="file" id="file" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary mt-3">Subir y Procesar</button>
</form>
        </div>
    </div>
</div>
@endsection
