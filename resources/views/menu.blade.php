<style>
    .nav-menu-container {
        background-color: #333333;
        color: white;
        display: flex;
        justify-content: space-around;
        padding: 15px 0;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        align-items: center;
    }
    .nav-menu-container a {
        color: #FF6347;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 5px;
        transition: all 0.3s;
    }
    .nav-menu-container a:hover {
        background-color: #555;
        transform: scale(1.05);
    }
    .nav-menu-container a.active {
        background-color: #FF6347;
        color: white;
    }
    .welcome-bar {
        background-color: #eee;
        padding: 10px;
        text-align: center;
        font-size: 0.9em;
    }
</style>

@php
    // Usamos 'optional' o valores por defecto para evitar errores si la sesión está vacía
    $userName = session('user_name', 'Invitado');
    $profileType = session('profile_type', 0);
    $profileName = session('profile_name', 'Sin Perfil');
@endphp

<nav class="nav-menu-container">
    {{-- Super Admin --}}
    @if($profileType == 1)
        <a href="{{ route('factura.index') }}" class="{{ request()->routeIs('factura.index') ? 'active' : '' }}">Inicio</a>
        <a href="{{ route('users.index') }}">Usuarios</a>
        <a href="{{ route('profile.index') }}">Perfiles</a>
        <a href="{{ route('empresas.index') }}">Empresas</a>
        <a href="{{ route('tasa_bcv.index') }}">Tasa BCV</a>
        <a href="{{ route('iva.index') }}">Iva</a>
        <a href="{{ route('user.index') }}">Cliente</a>
        <a href="{{ route('inventario.index') }}">Inventario</a>
    @endif

    {{-- Admin Steel --}}
    @if($profileType == 2)
        <a href="{{ route('factura.index') }}" class="{{ request()->routeIs('factura.index') ? 'active' : '' }}">Inicio</a>
        <a href="{{ route('users.index') }}">Usuarios</a>
        <a href="{{ route('empresas.index') }}">Empresas</a>
        <a href="{{ route('user.index') }}">Cliente</a>
        <a href="{{ route('inventario.index') }}">Inventario</a>
    @endif

    {{-- Ventas --}}
    @if($profileType == 3)
        <a href="{{ route('factura.index') }}" class="active">Inicio</a>
        <a href="{{ route('user.index') }}">Cliente</a>
    @endif

    {{-- Usuario Web --}}
    @if($profileType == 4)
        <a href="{{ route('factura.index') }}" class="active">Inicio</a>
    @endif

    {{-- Botón de Salida (solo si hay sesión iniciada) --}}
    @if(session('token'))
        <form action="{{ route('logout') }}" method="POST" style="display: inline; margin: 0;">
            @csrf
            <button class="btn btn-danger" type="submit" style="cursor:pointer;">Salir</button>
        </form>
    @endif
</nav>

<div class="welcome-bar">
    <strong>Usuario:</strong> {{ $userName }} |
    <strong>Perfil:</strong> {{ $profileName }}
</div>
