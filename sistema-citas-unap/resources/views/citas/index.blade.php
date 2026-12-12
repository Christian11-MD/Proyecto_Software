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
            box-shadow: 0 4px 15px rgba(20, 45, 90, .04);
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
            box-shadow: 0 5px 20px rgba(20, 45, 90, .05);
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

        .prioridad {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .prioridad-normal {
            background: #e9edf2;
            color: #536273;
        }

        .prioridad-alta {
            background: #fff0d6;
            color: #946200;
        }

        .prioridad-urgente {
            background: #ffe3e3;
            color: #ae3030;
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

        .detalle-bloque {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            color: #334155;
            white-space: pre-line;
        }

        .alerta-urgente {
            background: #fff5f5;
            border: 1px solid #fecaca;
            color: #991b1b;
            border-radius: 9px;
            padding: 10px;
            font-size: 12px;
            margin-top: 6px;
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
        $rol = Auth::user()->role ?? 'estudiante';

        $esEstudiante = $rol === 'estudiante';
        $esMedico = $rol === 'medico';
        $esAdministrativo = $rol === 'administrativo';

        $totalCitas = $citas->count();
        $pendientes = $citas->where('estado', 'pendiente')->count();
        $confirmadas = $citas->where('estado', 'confirmada')->count();
        $atendidas = $citas->where('estado', 'atendida')->count();
    @endphp

    <div class="gestion-page">
        <div class="gestion-container">

            {{-- CABECERA --}}
            <div class="gestion-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center">

                    <div>
                        <h2>
                            @if($esEstudiante)
                                Mis solicitudes de citas
                            @elseif($esMedico)
                                Gestión médica de citas
                            @else
                                Gestión administrativa de citas
                            @endif
                        </h2>

                        <p>
                            Servicio Médico Primario - Universidad Nacional del Altiplano
                        </p>
                    </div>

                    @if($esEstudiante)
                        <a href="{{ route('citas.create') }}" class="btn-nueva">
                            + Nueva cita médica
                        </a>
                    @endif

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

            {{-- TARJETAS DE RESUMEN --}}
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

            {{-- TABLA PRINCIPAL --}}
            <div class="tabla-card">

                <div class="tabla-header">
                    <h5>
                        @if($esEstudiante)
                            Historial de mis solicitudes
                        @elseif($esMedico)
                            Registro médico general de citas
                        @else
                            Agenda administrativa de citas
                        @endif
                    </h5>
                </div>

                {{-- FILTROS --}}
                <div class="filtro-barra">
                    <form method="GET" action="{{ route('citas.index') }}" class="row g-2 align-items-center">

                        <div class="col-md-3">
                            <select name="especialidad" class="form-select form-select-sm">
                                <option value="">Todas las especialidades</option>

                                @foreach(['Medicina General', 'Psicología', 'Obstetricia', 'Nutrición', 'Odontología', 'Enfermería'] as $esp)
                                    <option value="{{ $esp }}" {{ request('especialidad') === $esp ? 'selected' : '' }}>
                                        {{ $esp }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <select name="estado" class="form-select form-select-sm">
                                <option value="">Todos los estados</option>

                                @foreach(['pendiente', 'confirmada', 'atendida', 'cancelada'] as $est)
                                    <option value="{{ $est }}" {{ request('estado') === $est ? 'selected' : '' }}>
                                        {{ strtoupper($est) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
    <label for="filtro_fecha" class="form-label small fw-semibold">
        Fecha de cita
    </label>

    <input
        type="date"
        id="filtro_fecha"
        name="fecha"
        class="form-control form-control-sm"
        value="{{ request('fecha') }}"
    >
</div>
                        <div class="col-md-3 d-flex gap-2">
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

                        @if($esEstudiante)
                            <a href="{{ route('citas.create') }}" class="btn btn-primary btn-sm">
                                Solicitar una cita
                            </a>
                        @endif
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
                                    <th>Prioridad solicitada</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($citas as $cita)

                                    @php
                                        $estadoClase = match ($cita->estado) {
                                            'pendiente' => 'estado-pendiente',
                                            'confirmada' => 'estado-confirmada',
                                            'atendida' => 'estado-atendida',
                                            'cancelada' => 'estado-cancelada',
                                            default => 'estado-default',
                                        };

                                        $prioridad = $cita->prioridad ?? 'normal';

                                        $prioridadClase = match ($prioridad) {
                                            'alta' => 'prioridad-alta',
                                            'urgente' => 'prioridad-urgente',
                                            default => 'prioridad-normal',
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

                                        <td>{{ $cita->especialidad }}</td>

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
                                            <span class="prioridad {{ $prioridadClase }}">
                                                {{ strtoupper($prioridad) }}
                                            </span>

                                            @if($esAdministrativo && $prioridad === 'urgente')
                                                <div class="alerta-urgente">
                                                    Requiere revisión médica antes de cancelar.
                                                </div>
                                            @endif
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

                                                    <form action="{{ route('citas.estado', $cita) }}" method="POST" class="d-inline"
                                                        onsubmit="return confirm('¿Desea cancelar esta cita?')">
                                                        @csrf
                                                        @method('PATCH')

                                                        <input type="hidden" name="estado" value="cancelada">

                                                        <button type="submit" class="btn btn-outline-danger btn-accion">
                                                            Cancelar
                                                        </button>
                                                    </form>

                                                @elseif($cita->estado === 'atendida')

                                                    <button type="button" class="btn btn-outline-success btn-accion" data-bs-toggle="modal"
                                                        data-bs-target="#modalVerDiagnostico{{ $cita->id }}">
                                                        Ver diagnóstico
                                                    </button>

                                                @else

                                                    <span class="text-muted small">
                                                        Sin acciones
                                                    </span>

                                                @endif

                                                {{-- ACCIONES DEL MÉDICO Y ADMINISTRATIVO --}}
                                            @else

                                                <div class="d-flex flex-wrap">

                                                    @if($cita->estado === 'pendiente')

                                                        <form action="{{ route('citas.estado', $cita) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('PATCH')

                                                            <input type="hidden" name="estado" value="confirmada">

                                                            <button type="submit" class="btn btn-outline-primary btn-accion">
                                                                Confirmar
                                                            </button>
                                                        </form>

                                                    @endif

                                                    {{-- SOLAMENTE EL MÉDICO PUEDE ATENDER --}}
                                                    @if($esMedico && in_array($cita->estado, ['pendiente', 'confirmada']))

                                                        <button type="button" class="btn btn-outline-success btn-accion"
                                                            data-bs-toggle="modal" data-bs-target="#modalAtenderCita{{ $cita->id }}">
                                                            Atender
                                                        </button>

                                                    @endif

                                                    {{-- CANCELACIÓN ADMINISTRATIVA Y MÉDICA --}}
                                                    @if(in_array($cita->estado, ['pendiente', 'confirmada']))

                                                        @if($esMedico || ($esAdministrativo && $prioridad !== 'urgente'))

                                                            <form action="{{ route('citas.estado', $cita) }}" method="POST" class="d-inline"
                                                                onsubmit="return confirm('¿Desea cancelar esta cita?')">
                                                                @csrf
                                                                @method('PATCH')

                                                                <input type="hidden" name="estado" value="cancelada">

                                                                <button type="submit" class="btn btn-outline-danger btn-accion">
                                                                    Cancelar
                                                                </button>
                                                            </form>

                                                        @endif

                                                    @endif

                                                    {{-- SOLO EL MÉDICO PUEDE VER DIAGNÓSTICOS DE OTROS PACIENTES --}}
                                                    @if($esMedico && $cita->estado === 'atendida')

                                                        <button type="button" class="btn btn-outline-secondary btn-accion"
                                                            data-bs-toggle="modal" data-bs-target="#modalVerDiagnostico{{ $cita->id }}">
                                                            Ver diagnóstico
                                                        </button>

                                                    @endif

                                                    @if($cita->estado === 'cancelada')
                                                        <span class="text-muted small">
                                                            Sin acciones
                                                        </span>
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

            {{-- MODALES FUERA DE LA TABLA --}}
            @foreach($citas as $cita)

                {{-- MODAL PARA REGISTRAR ATENCIÓN: SOLO MÉDICO --}}
                @if($esMedico && in_array($cita->estado, ['pendiente', 'confirmada']))

                    <div class="modal fade" id="modalAtenderCita{{ $cita->id }}" tabindex="-1" aria-hidden="true">

                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">

                                <form action="{{ route('citas.atender', $cita) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold text-primary">
                                            Registrar atención - Cita #{{ $cita->id }}
                                        </h5>

                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">

                                        <p class="small text-muted mb-3">
                                            <strong>Paciente:</strong>
                                            {{ $cita->user->name ?? 'N/A' }}

                                            <br>

                                            <strong>Especialidad:</strong>
                                            {{ $cita->especialidad }}

                                            <br>

                                            <strong>Prioridad solicitada:</strong>
                                            {{ strtoupper($cita->prioridad ?? 'normal') }}
                                        </p>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">
                                                Motivo de consulta
                                            </label>

                                            <div class="detalle-bloque">
                                                {{ $cita->motivo }}
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">
                                                Diagnóstico médico *
                                            </label>

                                            <textarea name="diagnostico" rows="3" class="form-control" required minlength="5"
                                                placeholder="Ingrese el diagnóstico clínico del paciente...">{{ old('diagnostico') }}</textarea>
                                        </div>

                                        <div class="mb-2">
                                            <label class="form-label fw-semibold">
                                                Observaciones e indicaciones
                                            </label>

                                            <textarea name="observaciones" rows="3" class="form-control"
                                                placeholder="Tratamiento, recomendaciones o seguimiento (opcional)...">{{ old('observaciones') }}</textarea>
                                        </div>

                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                                            Cerrar
                                        </button>

                                        <button type="submit" class="btn btn-success btn-sm">
                                            Guardar y marcar atendida
                                        </button>
                                    </div>

                                </form>

                            </div>
                        </div>

                    </div>

                @endif

                {{-- MODAL DE DIAGNÓSTICO: MÉDICO Y PROPIO ESTUDIANTE --}}
                @if($cita->estado === 'atendida' && ($esMedico || $esEstudiante))

                    <div class="modal fade" id="modalVerDiagnostico{{ $cita->id }}" tabindex="-1" aria-hidden="true">

                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">

                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold text-success">
                                        Detalle médico - Cita #{{ $cita->id }}
                                    </h5>

                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">

                                    <p class="small text-muted mb-3">
                                        <strong>Especialidad:</strong>
                                        {{ $cita->especialidad }}

                                        <br>

                                        <strong>Fecha:</strong>
                                        {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}

                                        @if($cita->atendida_en)
                                            <br>
                                            <strong>Atendida el:</strong>
                                            {{ $cita->atendida_en->format('d/m/Y H:i') }}
                                        @endif
                                    </p>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold text-dark">
                                            Motivo de consulta
                                        </label>

                                        <div class="detalle-bloque">
                                            {{ $cita->motivo }}
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold text-dark">
                                            Diagnóstico médico
                                        </label>

                                        <div class="detalle-bloque">
                                            {{ $cita->diagnostico ?? 'Sin diagnóstico registrado.' }}
                                        </div>
                                    </div>

                                    <div>
                                        <label class="form-label fw-semibold text-dark">
                                            Observaciones e indicaciones
                                        </label>

                                        <div class="detalle-bloque">
                                            {{ $cita->observaciones ?: 'Sin observaciones adicionales.' }}
                                        </div>
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                                        Cerrar
                                    </button>
                                </div>

                            </div>
                        </div>

                    </div>

                @endif

            @endforeach

            {{-- VOLVER --}}
            <div class="mt-4">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-volver">
                    ← Volver al panel
                </a>
            </div>

        </div>
    </div>

@endsection
