@extends('layouts.app')

@section('content')

<style>
    .admin-page {
        background: #f3f6fb;
        min-height: 85vh;
        padding: 35px 15px;
    }

    .admin-container {
        max-width: 1200px;
        margin: auto;
    }

    .admin-header {
        background: linear-gradient(120deg, #153d70, #2867a8);
        color: white;
        padding: 28px 32px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .admin-header h2 {
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .admin-header p {
        color: #dceaff;
        margin: 0;
        font-size: 14px;
    }

    .tabla-card {
        background: white;
        border: 1px solid #e7edf5;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(20,45,90,.05);
    }

    .tabla-header {
        padding: 20px 25px;
        border-bottom: 1px solid #edf0f5;
    }

    .tabla-header h5 {
        color: #193b64;
        font-weight: 700;
        margin: 0;
    }

    .filtro-barra {
        padding: 15px 25px;
        background: #fafcff;
        border-bottom: 1px solid #edf0f5;
    }

    .tabla-usuarios {
        margin: 0;
        font-size: 13px;
    }

    .tabla-usuarios thead th {
        background: #f5f8fc;
        color: #52657c;
        font-weight: 700;
        padding: 14px 13px;
        border-bottom: 1px solid #e6edf5;
        white-space: nowrap;
    }

    .tabla-usuarios tbody td {
        padding: 14px 13px;
        vertical-align: middle;
        color: #475569;
        border-bottom: 1px solid #edf1f6;
    }

    .rol-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .rol-admin {
        background: #ffe3e3;
        color: #ae3030;
    }

    .rol-medico {
        background: #dcf5e9;
        color: #187347;
    }

    .rol-estudiante {
        background: #dceeff;
        color: #1d5b91;
    }
</style>

<div class="admin-page">
    <div class="admin-container">

        <div class="admin-header">
            <h2>Administración de usuarios y roles</h2>
            <p>Servicio Médico Primario - Universidad Nacional del Altiplano</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="tabla-card">
            <div class="tabla-header">
                <h5>Listado de usuarios registrados ({{ $usuarios->count() }})</h5>
            </div>

            <div class="filtro-barra">
                <form method="GET" action="{{ route('admin.usuarios.index') }}" class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <input type="text"
                               name="buscar"
                               value="{{ request('buscar') }}"
                               class="form-control form-select-sm"
                               placeholder="Buscar por nombre o correo...">
                    </div>

                    <div class="col-md-4">
                        <select name="rol" class="form-select form-select-sm">
                            <option value="">Todos los roles</option>
                            @foreach(['estudiante', 'administrativo', 'medico', 'admin'] as $r)
                                <option value="{{ $r }}" {{ request('rol') === $r ? 'selected' : '' }}>
                                    {{ strtoupper($r) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
                        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary btn-sm">Limpiar</a>
                    </div>
                </form>
            </div>

            @if($usuarios->isEmpty())
                <div class="p-5 text-center text-muted">
                    No se encontraron usuarios con los criterios seleccionados.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table tabla-usuarios align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Rol actual</th>
                                <th>Cambiar rol</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($usuarios as $usuario)
                                @php
                                    $rolActual = $usuario->role ?? 'estudiante';
                                    $badgeClase = match($rolActual) {
                                        'admin' => 'rol-admin',
                                        'medico' => 'rol-medico',
                                        default => 'rol-estudiante',
                                    };
                                @endphp
                                <tr>
                                    <td><strong>#{{ $usuario->id }}</strong></td>
                                    <td>{{ $usuario->name }}</td>
                                    <td>{{ $usuario->email }}</td>
                                    <td>
                                        <span class="rol-badge {{ $badgeClase }}">
                                            {{ $rolActual }}
                                        </span>
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.usuarios.rol', $usuario) }}"
                                              method="POST"
                                              class="d-flex align-items-center gap-2">
                                            @csrf
                                            @method('PATCH')

                                            <select name="role" class="form-select form-select-sm w-auto">
                                                @foreach(['estudiante', 'administrativo', 'medico', 'admin'] as $rolOpcion)
                                                    <option value="{{ $rolOpcion }}" {{ $rolActual === $rolOpcion ? 'selected' : '' }}>
                                                        {{ strtoupper($rolOpcion) }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                                Guardar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="mt-4 d-flex gap-2">
            <a href="{{ route('citas.index') }}" class="btn btn-outline-primary btn-sm">
                Ir a gestión de citas
            </a>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">
                ← Volver al panel
            </a>
        </div>

    </div>
</div>

@endsection

