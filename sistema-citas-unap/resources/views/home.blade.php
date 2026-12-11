@extends('layouts.app')

@section('content')

<style>
    .dashboard-page {
        background: #f1f5fb;
        min-height: 85vh;
        padding: 40px 15px;
    }

    .dashboard-container {
        max-width: 1150px;
        margin: auto;
    }

    .dashboard-welcome {
        background: linear-gradient(120deg, #153d70, #2867a8);
        border-radius: 18px;
        padding: 35px;
        color: white;
        margin-bottom: 30px;
        box-shadow: 0 8px 25px rgba(21, 61, 112, .15);
    }

    .dashboard-welcome h2 {
        font-size: 27px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .dashboard-welcome p {
        color: #dceaff;
        font-size: 14px;
        margin-bottom: 0;
        line-height: 1.7;
    }

    .welcome-label {
        display: inline-block;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 20px;
        padding: 6px 13px;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .dashboard-section-title {
        color: #193b64;
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .dashboard-card {
        background: white;
        border: 1px solid #e7edf5;
        border-radius: 15px;
        padding: 25px;
        height: 100%;
        box-shadow: 0 5px 18px rgba(20,45,90,.04);
        transition: transform .2s, box-shadow .2s;
    }

    .dashboard-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(20,45,90,.09);
    }

    .dashboard-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf2fc;
        color: #205b96;
        border-radius: 13px;
        font-size: 25px;
        margin-bottom: 18px;
    }

    .dashboard-card h5 {
        color: #193b64;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .dashboard-card p {
        color: #718096;
        font-size: 13px;
        line-height: 1.7;
        min-height: 44px;
    }

    .dashboard-btn {
        display: inline-block;
        background: #2365ae;
        color: white;
        padding: 10px 17px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }

    .dashboard-btn:hover {
        background: #174c88;
        color: white;
    }

    .dashboard-btn-outline {
        background: white;
        color: #2365ae;
        border: 1px solid #2365ae;
    }

    .dashboard-btn-outline:hover {
        background: #edf5ff;
        color: #174c88;
    }

    .dashboard-footer {
        margin-top: 30px;
        padding: 17px;
        text-align: center;
        color: #8492a6;
        font-size: 12px;
    }

    @media(max-width: 576px) {
        .dashboard-welcome {
            padding: 25px;
        }

        .dashboard-welcome h2 {
            font-size: 22px;
        }

        .dashboard-card p {
            min-height: auto;
        }
    }
    /* SPRINT 5: TARJETAS ESTADISTICAS */
    .sprint5-stat-card {
        background: #ffffff;
        border: 1px solid #e7edf5;
        border-radius: 15px;
        padding: 22px;
        height: 100%;
        box-shadow: 0 5px 18px rgba(20,45,90,.05);
        transition: transform .2s ease;
    }

    .sprint5-stat-card:hover {
        transform: translateY(-3px);
    }

    .sprint5-stat-label {
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
        margin-bottom: 10px;
    }

    .sprint5-stat-value {
        font-size: 32px;
        font-weight: 800;
        color: #153d70;
    }

    .sprint5-stat-description {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 6px;
    }
</style>

@php
    $usuario = Auth::user();
    $rol = $usuario->role ?? 'estudiante';
@endphp

<div class="dashboard-page">
    <div class="dashboard-container">

        <div class="dashboard-welcome">

            @if($rol === 'estudiante')

                <span class="welcome-label">PORTAL DEL ESTUDIANTE</span>
                <h2>¡Bienvenido, {{ $usuario->name }}!</h2>
                <p>
                    Desde este espacio puedes solicitar atención médica
                    y consultar el estado de tus citas en el Servicio
                    Médico Primario de la Universidad Nacional del Altiplano.
                </p>

            @elseif($rol === 'medico')

                <span class="welcome-label">PORTAL DEL PERSONAL MÉDICO</span>
                <h2>Bienvenido(a), Dr(a). {{ $usuario->name }}</h2>
                <p>
                    Administra tu agenda de pacientes, registra diagnósticos
                    y consulta las citas programadas para brindar una atención
                    médica organizada.
                </p>

            @elseif($rol === 'administrativo')

                <span class="welcome-label">PORTAL ADMINISTRATIVO</span>
                <h2>¡Bienvenido(a), {{ $usuario->name }}!</h2>
                <p>
                    Gestiona las solicitudes, confirma las citas y organiza
                    la programación de atención médica del servicio.
                </p>

            @elseif($rol === 'admin')

                <span class="welcome-label">ADMINISTRACIÓN DEL SISTEMA</span>
                <h2>¡Bienvenido(a), {{ $usuario->name }}!</h2>
                <p>
                    Accede a la supervisión general de las citas, administra
                    usuarios y roles y controla las operaciones del Servicio
                    Médico Primario UNA Puno.
                </p>

            @endif

        </div>

        {{-- SPRINT 5: RESUMEN POR ROL --}}
        @php
            $estadisticas = $data ?? [];
        @endphp

        <h4 class="dashboard-section-title">
            Resumen de actividad
        </h4>

        <div class="row g-3 mb-4">

            <div class="col-6 col-lg-3">
                <div class="sprint5-stat-card">
                    <div class="sprint5-stat-label">Citas pendientes</div>
                    <div class="sprint5-stat-value">
                        {{ $estadisticas['citasPendientes'] ?? 0 }}
                    </div>
                    <div class="sprint5-stat-description">
                        En espera de confirmación
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="sprint5-stat-card">
                    <div class="sprint5-stat-label">Citas confirmadas</div>
                    <div class="sprint5-stat-value">
                        {{ $estadisticas['citasConfirmadas'] ?? 0 }}
                    </div>
                    <div class="sprint5-stat-description">
                        Programadas para atención
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="sprint5-stat-card">
                    <div class="sprint5-stat-label">Citas atendidas</div>
                    <div class="sprint5-stat-value">
                        {{ $estadisticas['citasAtendidas'] ?? 0 }}
                    </div>
                    <div class="sprint5-stat-description">
                        Atenciones registradas
                    </div>
                </div>
            </div>

            @if(in_array($rol, ['admin', 'administrativo']))
                <div class="col-6 col-lg-3">
                    <div class="sprint5-stat-card">
                        <div class="sprint5-stat-label">
                            Total de pacientes
                        </div>
                        <div class="sprint5-stat-value">
                            {{ $estadisticas['totalPacientes'] ?? 0 }}
                        </div>
                        <div class="sprint5-stat-description">
                            Estudiantes registrados
                        </div>
                    </div>
                </div>
            @endif

        </div>
        @if($rol === 'estudiante')

            <h4 class="dashboard-section-title">
                Servicios disponibles
            </h4>

            <div class="row g-4">

                <div class="col-md-6">
                    <div class="dashboard-card">
                        <div class="dashboard-icon">📅</div>

                        <h5>Solicitar cita médica</h5>

                        <p>
                            Registra una nueva solicitud de atención
                            seleccionando la especialidad, fecha y hora.
                        </p>

                        <a href="{{ route('citas.create') }}"
                           class="dashboard-btn">
                            Solicitar cita →
                        </a>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="dashboard-card">
                        <div class="dashboard-icon">📋</div>

                        <h5>Mis solicitudes</h5>

                        <p>
                            Consulta tu historial y revisa el estado
                            de las solicitudes de citas registradas.
                        </p>

                        <a href="{{ route('citas.index') }}"
                           class="dashboard-btn dashboard-btn-outline">
                            Ver solicitudes →
                        </a>
                    </div>
                </div>

            </div>

        @elseif($rol === 'medico')

            <h4 class="dashboard-section-title">
                Gestión de atención médica
            </h4>

            <div class="row g-4">

                <div class="col-md-6">
                    <div class="dashboard-card">
                        <div class="dashboard-icon">🩺</div>

                        <h5>Citas programadas</h5>

                        <p>
                            Consulta la agenda de pacientes, atiende citas
                            y registra diagnósticos y observaciones médicas.
                        </p>

                        <a href="{{ route('citas.index') }}"
                           class="dashboard-btn">
                            Ver agenda de citas →
                        </a>
                    </div>
                </div>

            </div>

        @elseif($rol === 'administrativo')

            <h4 class="dashboard-section-title">
                Herramientas administrativas
            </h4>

            <div class="row g-4">

                <div class="col-md-6">
                    <div class="dashboard-card">
                        <div class="dashboard-icon">📊</div>

                        <h5>Gestión general de citas</h5>

                        <p>
                            Visualiza las solicitudes y administra
                            la programación de las citas médicas.
                        </p>

                        <a href="{{ route('citas.index') }}"
                           class="dashboard-btn">
                            Gestionar citas →
                        </a>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="dashboard-card">
                        <div class="dashboard-icon">➕</div>

                        <h5>Registrar cita presencial</h5>

                        <p>
                            Registra una solicitud de atención médica
                            directamente desde el área administrativa.
                        </p>

                        <a href="{{ route('citas.create') }}"
                           class="dashboard-btn dashboard-btn-outline">
                            Nueva cita →
                        </a>
                    </div>
                </div>

            </div>

        @elseif($rol === 'admin')

            <h4 class="dashboard-section-title">
                Administración y supervisión
            </h4>

            <div class="row g-4">

                <div class="col-md-6">
                    <div class="dashboard-card">
                        <div class="dashboard-icon">📈</div>

                        <h5>Supervisión de citas</h5>

                        <p>
                            Consulta las solicitudes registradas, atiende
                            citas y supervisa el funcionamiento del módulo.
                        </p>

                        <a href="{{ route('citas.index') }}"
                           class="dashboard-btn">
                            Ver todas las citas →
                        </a>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="dashboard-card">
                        <div class="dashboard-icon">👥</div>

                        <h5>Gestión de usuarios y roles</h5>

                        <p>
                            Administra los usuarios registrados y asigna
                            los roles de estudiante, médico o administrador.
                        </p>

                        <a href="{{ route('admin.usuarios.index') }}"
                           class="dashboard-btn dashboard-btn-outline">
                            Administrar usuarios →
                        </a>
                    </div>
                </div>

            </div>

        @endif

        <div class="dashboard-footer">
            Servicio Médico Primario · Universidad Nacional del Altiplano
        </div>

    </div>
</div>

@endsection
