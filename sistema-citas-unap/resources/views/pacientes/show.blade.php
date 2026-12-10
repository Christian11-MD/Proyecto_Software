@extends('layouts.app')

@section('content')

    <style>
        .hist-page {
            min-height: 90vh;
            background: #f1f5fb;
            padding: 36px 16px 65px;
        }

        .hist-container {
            max-width: 1180px;
            margin: auto;
        }

        .hist-header {
            background: linear-gradient(120deg, #153d70, #2867a8);
            color: white;
            border-radius: 18px;
            padding: 35px;
            margin-bottom: 25px;
            box-shadow: 0 10px 28px rgba(21, 61, 112, .12);
        }

        .hist-tag {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 25px;
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .20);
            font-size: 12px;
            margin-bottom: 14px;
        }

        .hist-header h1 {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .hist-header p {
            color: #dceaff;
            margin: 0;
        }

        .hist-card {
            background: white;
            border: 1px solid #e7edf5;
            border-radius: 16px;
            padding: 27px;
            margin-bottom: 24px;
            box-shadow: 0 5px 20px rgba(20, 45, 90, .04);
        }

        .hist-title {
            color: #153d70;
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .hist-profile {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-bottom: 22px;
            border-bottom: 1px solid #edf1f6;
            margin-bottom: 22px;
        }

        .hist-avatar {
            width: 68px;
            height: 68px;
            border-radius: 18px;
            background: #eaf2fd;
            color: #2867a8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 29px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .hist-profile h2 {
            color: #153d70;
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .hist-muted {
            color: #8492a6;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .hist-data {
            background: #f8fafd;
            border: 1px solid #edf1f6;
            padding: 17px;
            border-radius: 12px;
            height: 100%;
        }

        .hist-data-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #8592a3;
            margin-bottom: 7px;
        }

        .hist-data-value {
            display: block;
            color: #23476c;
            font-size: 15px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .hist-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            background: #2867a8;
            color: white;
            text-decoration: none;
            transition: .2s;
        }

        .hist-btn:hover {
            background: #153d70;
            color: white;
        }

        .hist-btn-light {
            background: #edf3fa;
            color: #23598e;
        }

        .hist-btn-light:hover {
            background: #dfeaf7;
            color: #153d70;
        }

        .hist-stat {
            background: #f3f7fc;
            border-radius: 13px;
            padding: 19px;
            text-align: center;
        }

        .hist-stat strong {
            display: block;
            color: #153d70;
            font-size: 28px;
            font-weight: 800;
        }

        .hist-stat span {
            color: #718096;
            font-size: 13px;
        }

        .hist-appointment {
            border: 1px solid #e6edf5;
            border-radius: 14px;
            margin-top: 18px;
            overflow: hidden;
        }

        .hist-appointment-head {
            background: #f6f9fd;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .hist-appointment-head h3 {
            font-size: 17px;
            font-weight: 800;
            color: #153d70;
            margin-bottom: 5px;
        }

        .hist-appointment-body {
            padding: 20px;
        }

        .hist-field {
            margin-bottom: 17px;
        }

        .hist-field-label {
            color: #8090a4;
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .hist-field-value {
            color: #344c68;
            font-size: 14px;
            line-height: 1.7;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .hist-badge {
            padding: 7px 12px;
            border-radius: 24px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .hist-pendiente {
            background: #fff3cd;
            color: #926500;
        }

        .hist-confirmada {
            background: #dbeafe;
            color: #1e40af;
        }

        .hist-atendida {
            background: #d1fae5;
            color: #065f46;
        }

        .hist-cancelada {
            background: #fee2e2;
            color: #991b1b;
        }

        .hist-otro {
            background: #e9edf3;
            color: #475569;
        }

        .hist-empty {
            padding: 48px 20px;
            text-align: center;
            color: #718096;
        }

        .hist-empty h3 {
            color: #153d70;
            font-size: 18px;
            font-weight: 800;
        }

        @media(max-width: 768px) {
            .hist-header {
                padding: 26px;
            }

            .hist-header h1 {
                font-size: 23px;
            }

            .hist-card {
                padding: 20px;
            }

            .hist-profile {
                align-items: flex-start;
            }

            .hist-avatar {
                width: 54px;
                height: 54px;
                font-size: 23px;
            }
        }
    </style>

    <div class="hist-page">
        <div class="hist-container">

            {{-- ENCABEZADO PRINCIPAL --}}
            <span class="hist-tag">
                {{ $esMedico ? 'HISTORIAL CLÍNICO' : 'INFORMACIÓN DEL PACIENTE' }}
            </span>

            <h1>
                {{ $esMedico ? 'Historial del paciente' : 'Ficha del paciente' }}
            </h1>
            {{-- MENSAJE DE CONFIRMACIÓN --}}
            @if(session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            {{-- DATOS DEL PACIENTE --}}
            <div class="hist-card">

                <div class="hist-profile">
                    <div class="hist-avatar">
                        {{ mb_strtoupper(
        mb_substr($paciente->name, 0, 1)
    ) }}
                    </div>

                    <div>
                        <h2>{{ $paciente->name }}</h2>
                        <div class="hist-muted">
                            {{ $paciente->email }}
                        </div>
                    </div>
                </div>

                <h3 class="hist-title">
                    Información del paciente
                </h3>

                <div class="row g-3">

                    <div class="col-md-4">
                        <div class="hist-data">
                            <span class="hist-data-label">DNI</span>
                            <span class="hist-data-value">
                                {{ $paciente->dni ?: 'No registrado' }}
                            </span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="hist-data">
                            <span class="hist-data-label">
                                Código universitario
                            </span>
                            <span class="hist-data-value">
                                {{ $paciente->codigo_universitario
        ?: 'No registrado' }}
                            </span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="hist-data">
                            <span class="hist-data-label">Teléfono</span>
                            <span class="hist-data-value">
                                {{ $paciente->telefono ?: 'No registrado' }}
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="hist-data">
                            <span class="hist-data-label">
                                Fecha de nacimiento
                            </span>
                            <span class="hist-data-value">
                                {{ $paciente->fecha_nacimiento
        ? $paciente->fecha_nacimiento->format('d/m/Y')
        : 'No registrada' }}
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="hist-data">
                            <span class="hist-data-label">
                                Escuela profesional
                            </span>
                            <span class="hist-data-value">
                                {{ $paciente->escuela_profesional
        ?: 'No registrada' }}
                            </span>
                        </div>
                    </div>

                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">

                    <a href="{{ route('pacientes.index') }}" class="hist-btn hist-btn-light">
                        Volver a pacientes
                    </a>

                    @if(in_array(Auth::user()->role, ['administrativo', 'admin'], true))
                        <a href="{{ route('pacientes.edit', $paciente->id) }}" class="hist-btn">
                            Editar ficha del paciente
                        </a>
                    @endif

                </div>
            </div>

            {{-- RESUMEN DEL HISTORIAL --}}
            @if($esMedico)

                @php
                    $totalCitas = $paciente->citas->count();

                    $atendidas = $paciente->citas
                        ->where('estado', 'atendida')->count();

                    $pendientes = $paciente->citas
                        ->where('estado', 'pendiente')->count();
                @endphp

                <div class="hist-card">
                    <h3 class="hist-title">
                        Resumen de atenciones
                    </h3>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <div class="hist-stat">
                                <strong>{{ $totalCitas }}</strong>
                                <span>Total de citas</span>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="hist-stat">
                                <strong>{{ $atendidas }}</strong>
                                <span>Citas atendidas</span>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="hist-stat">
                                <strong>{{ $pendientes }}</strong>
                                <span>Citas pendientes</span>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- HISTORIAL DE CITAS --}}
                <div class="hist-card">

                    <h3 class="hist-title">
                        Historial de citas médicas
                    </h3>

                    <p class="hist-muted">
                        Registro cronológico de las solicitudes y
                        atenciones médicas del paciente.
                    </p>

                    @forelse($paciente->citas as $cita)

                        @php
                            $estado = strtolower($cita->estado ?? '');
                            $claseEstado = in_array(
                                $estado,
                                [
                                    'pendiente',
                                    'confirmada',
                                    'atendida',
                                    'cancelada'
                                ]
                            ) ? $estado : 'otro';
                        @endphp

                        <div class="hist-appointment">

                            <div class="hist-appointment-head">

                                <div>
                                    <h3>
                                        {{ $cita->especialidad
                        ?: 'Atención médica' }}
                                    </h3>

                                    <div class="hist-muted">
                                        {{ $cita->fecha
                        ? \Carbon\Carbon::parse(
                            $cita->fecha
                        )->format('d/m/Y')
                        : 'Sin fecha' }}

                                        ·

                                        {{ $cita->hora
                        ? substr((string) $cita->hora, 0, 5)
                        : 'Sin hora' }}
                                    </div>
                                </div>

                                <span class="hist-badge hist-{{ $claseEstado }}">
                                    {{ $cita->estado ?: 'Sin estado' }}
                                </span>

                            </div>

                            <div class="hist-appointment-body">
                                <div class="row">

                                    <div class="col-md-6">
                                        <div class="hist-field">
                                            <span class="hist-field-label">
                                                Motivo de consulta
                                            </span>
                                            <div class="hist-field-value">{{ $cita->motivo ?: 'No registrado' }}</div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="hist-field">
                                            <span class="hist-field-label">
                                                Fecha de atención
                                            </span>
                                            <div class="hist-field-value">
                                                {{ $cita->atendida_en
                        ? $cita->atendida_en->format(
                            'd/m/Y H:i'
                        )
                        : 'Sin atención registrada' }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="hist-field">
                                            <span class="hist-field-label">
                                                Diagnóstico
                                            </span>
                                            <div class="hist-field-value">{{ $cita->diagnostico ?: 'No registrado' }}</div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="hist-field">
                                            <span class="hist-field-label">
                                                Observaciones médicas
                                            </span>
                                            <div class="hist-field-value">{{ $cita->observaciones ?: 'No registradas' }}</div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                    @empty

                        <div class="hist-empty">
                            <h3>Sin historial de citas</h3>
                            <p>
                                Este paciente todavía no tiene
                                atenciones o solicitudes registradas.
                            </p>
                        </div>

                    @endforelse

                </div>
            @endif

        </div>
    </div>

@endsection