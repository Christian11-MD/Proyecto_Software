@extends('layouts.app')

@section('content')
    <style>
        .pac-page {
            min-height: 90vh;
            background: #f1f5fb;
            padding: 38px 16px 65px;
        }

        .pac-container {
            max-width: 1200px;
            margin: auto;
        }

        .pac-hero {
            background: linear-gradient(120deg, #153d70, #2867a8);
            color: white;
            border-radius: 18px;
            padding: 34px;
            margin-bottom: 25px;
            box-shadow: 0 10px 28px rgba(21, 61, 112, .12);
        }

        .pac-hero h1 {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .pac-hero p {
            color: #dceaff;
            margin-bottom: 0;
        }

        .pac-tag {
            display: inline-block;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 30px;
            padding: 6px 13px;
            font-size: 12px;
            margin-bottom: 14px;
        }

        .pac-card {
            background: #fff;
            border: 1px solid #e7edf5;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(20, 45, 90, .04);
            padding: 26px;
            margin-bottom: 24px;
        }

        .pac-card h2 {
            color: #153d70;
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .pac-muted {
            font-size: 14px;
            color: #78879b;
        }

        .pac-search {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
        }

        .pac-search input {
            flex: 1;
            min-width: 220px;
            padding: 13px 16px;
            border: 1px solid #dce4ef;
            border-radius: 10px;
            background: #fbfcfe;
            outline: none;
        }

        .pac-search input:focus {
            border-color: #2867a8;
            box-shadow: 0 0 0 3px rgba(40, 103, 168, .10);
        }

        .pac-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border: 0;
            border-radius: 10px;
            padding: 12px 20px;
            background: #2867a8;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .pac-button:hover {
            background: #153d70;
            color: white;
        }

        .pac-button-light {
            background: #edf3fa;
            color: #23598e;
        }

        .pac-button-light:hover {
            background: #e0ecf8;
            color: #153d70;
        }

        .pac-table-wrap {
            overflow-x: auto;
        }

        .pac-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .pac-table th {
            padding: 15px;
            background: #f3f7fc;
            color: #52657e;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
            font-weight: 800;
        }

        .pac-table td {
            padding: 17px 15px;
            border-bottom: 1px solid #edf1f6;
            color: #40546d;
            font-size: 14px;
            vertical-align: middle;
        }

        .pac-table tbody tr:hover {
            background: #f8fbff;
        }

        .pac-name {
            font-weight: 800;
            color: #153d70;
        }

        .pac-email {
            font-size: 12px;
            color: #8390a1;
            margin-top: 4px;
            overflow-wrap: anywhere;
        }

        .pac-avatar {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: #eaf2fd;
            color: #2867a8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .pac-count {
            display: inline-block;
            background: #e9f3fd;
            color: #245a93;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 800;
        }

        .pac-action {
            display: inline-block;
            padding: 9px 13px;
            border: 1px solid #bfd6ef;
            color: #205b96;
            text-decoration: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .pac-action:hover {
            background: #2867a8;
            color: #fff;
        }

        .pac-empty {
            padding: 55px 20px;
            text-align: center;
            color: #718096;
        }

        .pac-empty h3 {
            font-size: 19px;
            color: #153d70;
            font-weight: 700;
        }

        .pac-footer {
            padding-top: 20px;
        }

        @media (max-width: 768px) {
            .pac-hero {
                padding: 25px 22px;
            }

            .pac-hero h1 {
                font-size: 23px;
            }

            .pac-card {
                padding: 20px;
            }

            .pac-search {
                flex-direction: column;
            }

            .pac-search input,
            .pac-search button,
            .pac-search a {
                width: 100%;
            }
        }
    </style>

    <div class="pac-page">
        <div class="pac-container">

            {{-- ENCABEZADO --}}
            <div class="pac-hero">
                <span class="pac-tag">
                    GESTIÓN DE PACIENTES
                </span>

                <h1>Búsqueda de pacientes</h1>

                <p>
                    Servicio Médico Primario -
                    Universidad Nacional del Altiplano
                </p>
            </div>

            {{-- BUSCADOR --}}
            <div class="pac-card">
                <h2>Consultar pacientes registrados</h2>

                <p class="pac-muted">
                    Busca utilizando nombres, correo electrónico,
                    DNI o código universitario.
                </p>

                <form method="GET" action="{{ route('pacientes.index') }}" class="pac-search">

                    <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Ingrese nombre, DNI o código..."
                        aria-label="Buscar pacientes">

                    <button type="submit" class="pac-button">
                        Buscar paciente
                    </button>

                    @if($buscar !== '')
                        <a href="{{ route('pacientes.index') }}" class="pac-button pac-button-light">
                            Limpiar
                        </a>
                    @endif

                </form>
            </div>

            {{-- RESULTADOS --}}
            <div class="pac-card">

                <div class="d-flex justify-content-between
                                align-items-center flex-wrap gap-2 mb-4">

                    <div>
                        <h2>Pacientes registrados</h2>
                        <p class="pac-muted mb-0">
                            Resultados encontrados:
                            <strong>{{ $pacientes->total() }}</strong>
                        </p>
                    </div>

                    <a href="{{ route('home') }}" class="pac-button pac-button-light">
                        Volver al panel
                    </a>
                </div>

                <div class="pac-table-wrap">
                    <table class="pac-table">
                        <thead>
                            <tr>
                                <th>Paciente</th>
                                <th>DNI</th>
                                <th>Código universitario</th>
                                <th>Escuela profesional</th>
                                <th>Citas</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($pacientes as $paciente)
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center gap-3">
                                                                <div class="pac-avatar">
                                                                    {{ mb_strtoupper(
                                    mb_substr($paciente->name, 0, 1)
                                ) }}
                                                                </div>

                                                                <div>
                                                                    <div class="pac-name">
                                                                        {{ $paciente->name }}
                                                                    </div>

                                                                    <div class="pac-email">
                                                                        {{ $paciente->email }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td>
                                                            {{ $paciente->dni ?? 'No registrado' }}
                                                        </td>

                                                        <td>
                                                            {{ $paciente->codigo_universitario
                                    ?? 'No registrado' }}
                                                        </td>

                                                        <td>
                                                            {{ $paciente->escuela_profesional
                                    ?? 'No registrada' }}
                                                        </td>

                                                        <td>
                                                            <span class="pac-count">
                                                                {{ $paciente->citas_count }}
                                                            </span>
                                                        </td>

                                                        <td>
                                                            <a href="{{ route('pacientes.show', $paciente->id) }}" class="pac-action">
                                                                @if(Auth::user()->role === 'medico')
                                                                    Ver historial clínico
                                                                @else
                                                                    Ver ficha
                                                                @endif
                                                            </a>
                                                        </td>
                                                    </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="pac-empty">
                                            <h3>No se encontraron pacientes</h3>
                                            <p>
                                                Verifica los datos ingresados
                                                e intenta nuevamente.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINACIÓN --}}
                @if($pacientes->hasPages())
                    <div class="pac-footer">
                        {{ $pacientes->links('pagination::bootstrap-5') }}
                    </div>
                @endif

            </div>

        </div>
    </div>
@endsection