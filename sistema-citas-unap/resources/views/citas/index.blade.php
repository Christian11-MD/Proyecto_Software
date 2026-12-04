@extends('layouts.app')

@section('content')

<style>
    .gestion-page {
        background: #f3f6fb;
        min-height: 85vh;
        padding: 35px 15px;
    }

    .gestion-container {
        max-width: 1250px;
        margin: auto;
    }

    .gestion-header {
        background: linear-gradient(120deg, #153d70, #2867a8);
        color: white;
        padding: 28px 32px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .gestion-header h2 {
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .gestion-header p {
        color: #dceaff;
        margin: 0;
        font-size: 14px;
    }

    .btn-nueva {
        background: white;
        color: #174b82;
        border: none;
        border-radius: 9px;
        padding: 11px 18px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
    }

    .btn-nueva:hover {
        background: #eaf2fc;
        color: #153d70;
    }

    .resumen-card {
        background: white;
        border: 1px solid #e7edf5;
        border-radius: 13px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 4px 15px rgba(20,45,90,.04);
    }

    .resumen-card span {
        display: block;
        color: #718096;
        font-size: 13px;
        margin-bottom: 9px;
    }

    .resumen-card h3 {
        font-size: 27px;
        font-weight: 700;
        color: #193b64;
        margin: 0;
    }

    .tabla-card {
        background: white;
        border: 1px solid #e7edf5;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(20,45,90,.05);
    }

    .tabla-header {
        padding: 22px 25px;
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

    .tabla-citas {
        margin: 0;
        font-size: 13px;
    }

    .tabla-citas thead th {
        background: #f5f8fc;
        color: #52657c;
        font-weight: 700;
        padding: 15px 13px;
        border-bottom: 1px solid #e6edf5;
        white-space: nowrap;
    }

    .tabla-citas tbody td {
        padding: 16px 13px;
        vertical-align: middle;
        color: #475569;
        border-bottom: 1px solid #edf1f6;
    }

    .tabla-citas tbody tr:hover {
        background: #f8fbff;
    }

    .paciente-nombre {
        color: #193b64;
        font-weight: 600;
    }

    .estado {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .estado-pendiente {
        background: #fff4d6;
        color: #946200;
    }

    .estado-confirmada {
        background: #dceeff;
        color: #1d5b91;
    }

    .estado-atendida {
        background: #dcf5e9;
        color: #187347;
    }

    .estado-cancelada {
        background: #ffe3e3;
        color: #ae3030;
    }

    .estado-default {
        background: #e9edf2;
        color: #536273;
    }

    .btn-accion {
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
        padding: 7px 10px;
        margin: 2px;
        white-space: nowrap;
    }

    .sin-citas {
        padding: 55px 20px;
        text-align: center;
    }

    .sin-citas h5 {
        color: #193b64;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .sin-citas p {
        color: #8492a6;
        font-size: 14px;
    }

    .btn-volver {
        border-radius: 9px;
        padding: 10px 18px;
        font-weight: 600;
    }

    @media(max-width: 768px) {
        .gestion-header {
            padding: 23px;
        }

        .gestion-header h2 {
            font-size: 21px;
        }

        .gestion-header .btn-nueva {
            margin-top: 17px;
        }
    }
</style>

@php
    $esEstudiante = Auth::user()->role === 'estudiante';
    $totalCitas = $citas->count();
    $pendientes = $citas->where('estado', 'pendiente')->count();
    $confirmadas = $citas->where('estado', 'confirmada')->count();
    $atendidas = $citas->where('estado', 'atendida')->count();
@endphp

<div class="gestion-page">
    <div class="gestion-container">

        {{-- ENCABEZADO --}}
        <div class="gestion-header">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h2>
                        {{ $esEstudiante ? 'Mis solicitudes de citas' : 'Gestión de citas médicas' }}
                    </h2>

                    <p>
                        Servicio Médico Primario - Universidad Nacional del Altiplano
                    </p>
                </div>

                <a href="{{ route('citas.create') }}" class="btn-nueva">
                    + Nueva cita médica
                </a>
            </div>
        </div>

        {{-- MENSAJES --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- TARJETAS RESUMEN --}}
        <div class="row g-3 mb-4">

            <div class="col-6 col-lg-3">
                <div class="resumen-card">
                    <span>Total de citas</span>
                    <h3>{{ $totalCitas }}</h3>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="resumen-card">
                    <span>Pendientes</span>
                    <h3>{{ $pendientes }}</h3>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="resumen-card">
                    <span>Confirmadas</span>
                    <h3>{{ $confirmadas }}</h3>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="resumen-card">
                    <span>Atendidas</span>
                    <h3>{{ $atendidas }}</h3>
                </div>
            </div>

        </div>

        {{-- TABLA DE CITAS --}}
        <div class="tabla-card">

            <div class="tabla-header">
                <h5>
                    {{ $esEstudiante ? 'Historial de mis solicitudes' : 'Registro general de citas' }}
                </h5>
            </div>

            {{-- FILTROS POR ESPECIALIDAD Y ESTADO --}}
            <div class="filtro-barra">
                <form method="GET" action="{{ route('citas.index') }}" class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <select name="especialidad" class="form-select form-select-sm">
                            <option value="">Todas las especialidades</option>
                            @foreach(['Medicina General', 'Odontología', 'Psicología', 'Obstetricia'] as $esp)
                                <option value="{{ $esp }}" {{ request('especialidad') === $esp ? 'selected' : '' }}>
                                    {{ $esp }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <select name="estado" class="form-select form-select-sm">
                            <option value="">Todos los estados</option>
                            @foreach(['pendiente', 'confirmada', 'atendida', 'cancelada'] as $est)
                                <option value="{{ $est }}" {{ request('estado') === $est ? 'selected' : '' }}>
                                    {{ strtoupper($est) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">
                            Filtrar
                        </button>
                        <a href="{{ route('citas.index') }}" class="btn btn-outline-secondary btn-sm">
                            Limpiar
                        </a>
                    </div>
                </form>
            </div>

            @if($citas->isEmpty())

                <div class="sin-citas">
                    <h5>No hay citas registradas</h5>

                    <p>
                        Actualmente no existen solicitudes de atención médica para mostrar.
                    </p>

                    <a href="{{ route('citas.create') }}"
                       class="btn btn-primary btn-sm">
                        Solicitar una cita
                    </a>
                </div>

            @else

                <div class="table-responsive">

                    <table class="table tabla-citas align-middle">

                        <thead>
                            <tr>
                                <th>N.º</th>

                                @if(!$esEstudiante)
                                    <th>Paciente</th>
                                @endif

                                <th>Especialidad</th>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Motivo</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($citas as $cita)

                                @php
                                    $estadoClase = match($cita->estado) {
                                        'pendiente' => 'estado-pendiente',
                                        'confirmada' => 'estado-confirmada',
                                        'atendida' => 'estado-atendida',
                                        'cancelada' => 'estado-cancelada',
                                        default => 'estado-default',
                                    };
                                @endphp

                                <tr>

                                    <td>
                                        <strong>#{{ $cita->id }}</strong>
                                    </td>

                                    @if(!$esEstudiante)
                                        <td>
                                            <div class="paciente-nombre">
                                                {{ $cita->user->name ?? 'Usuario eliminado' }}
                                            </div>

                                            <small class="text-muted">
                                                {{ $cita->user->email ?? '' }}
                                            </small>
                                        </td>
                                    @endif

                                    <td>
                                        {{ $cita->especialidad }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($cita->hora)->format('H:i') }}
                                    </td>

                                    <td>
                                        {{ \Illuminate\Support\Str::limit($cita->motivo, 45) }}
                                    </td>

                                    <td>
                                        <span class="estado {{ $estadoClase }}">
                                            {{ strtoupper($cita->estado) }}
                                        </span>
                                    </td>

                                    <td>

                                        {{-- ACCIONES DEL ESTUDIANTE --}}
                                        @if($esEstudiante)

                                            @if($cita->estado === 'pendiente')

                                                <form
                                                    action="{{ route('citas.estado', $cita) }}"
                                                    method="POST"
                                                    class="d-inline"
                                                    onsubmit="return confirm('¿Desea cancelar esta cita?')"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <input
                                                        type="hidden"
                                                        name="estado"
                                                        value="cancelada"
                                                    >

                                                    <button type="submit"
                                                            class="btn btn-outline-danger btn-accion">
                                                        Cancelar
                                                    </button>
                                                </form>

                                            @else

                                                <span class="text-muted small">
                                                    Sin acciones
                                                </span>

                                            @endif

                                        {{-- ACCIONES DE OTROS ROLES --}}
                                        @else

                                            <div class="d-flex flex-wrap">

                                                @if($cita->estado === 'pendiente')

                                                    <form
                                                        action="{{ route('citas.estado', $cita) }}"
                                                        method="POST"
                                                        class="d-inline"
                                                    >
                                                        @csrf
                                                        @method('PATCH')

                                                        <input type="hidden"
                                                               name="estado"
                                                               value="confirmada">

                                                        <button type="submit"
                                                                class="btn btn-outline-primary btn-accion">
                                                            Confirmar
                                                        </button>
                                                    </form>

                                                @endif

                                                @if(in_array($cita->estado, ['pendiente', 'confirmada']))

                                                    <form
                                                        action="{{ route('citas.estado', $cita) }}"
                                                        method="POST"
                                                        class="d-inline"
                                                    >
                                                        @csrf
                                                        @method('PATCH')

                                                        <input type="hidden"
                                                               name="estado"
                                                               value="atendida">

                                                        <button type="submit"
                                                                class="btn btn-outline-success btn-accion">
                                                            Atender
                                                        </button>
                                                    </form>

                                                    <form
                                                        action="{{ route('citas.estado', $cita) }}"
                                                        method="POST"
                                                        class="d-inline"
                                                        onsubmit="return confirm('¿Desea cancelar esta cita?')"
                                                    >
                                                        @csrf
                                                        @method('PATCH')

                                                        <input type="hidden"
                                                               name="estado"
                                                               value="cancelada">

                                                        <button type="submit"
                                                                class="btn btn-outline-danger btn-accion">
                                                            Cancelar
                                                        </button>
                                                    </form>

                                                @endif

                                            </div>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>

        {{-- VOLVER AL PANEL --}}
        <div class="mt-4">
            <a href="{{ route('home') }}"
               class="btn btn-outline-secondary btn-volver">
                ← Volver al panel
            </a>
        </div>

    </div>
</div>

@endsection
