@extends('layouts.app')

@section('content')

    <style>
        .cita-page {
            background: #f3f6fb;
            min-height: 85vh;
            padding: 40px 15px;
        }

        .cita-card {
            max-width: 950px;
            margin: auto;
            background: #fff;
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(20, 45, 90, .08);
        }

        .cita-header {
            background: linear-gradient(120deg, #123b70, #2563a6);
            color: white;
            padding: 30px 35px;
        }

        .cita-header h2 {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .cita-header p {
            margin: 0;
            color: #dceaff;
            font-size: 14px;
        }

        .cita-body {
            padding: 35px;
        }

        .seccion-titulo {
            color: #193b64;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .campo-cita {
            margin-bottom: 22px;
        }

        .campo-cita label {
            color: #334155;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .campo-cita .form-control,
        .campo-cita .form-select {
            min-height: 48px;
            border: 1px solid #dce3ed;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 14px;
            background-color: #fbfdff;
        }

        .campo-cita textarea.form-control {
            min-height: 115px;
            resize: vertical;
        }

        .campo-cita .form-control:focus,
        .campo-cita .form-select:focus {
            border-color: #3478c8;
            box-shadow: 0 0 0 3px rgba(52, 120, 200, .12);
        }

        .ayuda-cita {
            color: #8492a6;
            font-size: 12px;
            margin-top: 6px;
        }

        .cita-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            border-top: 1px solid #edf0f5;
            padding-top: 25px;
            margin-top: 10px;
        }

        .btn-cita {
            border-radius: 10px;
            padding: 12px 22px;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-enviar {
            background: #2365ae;
            border: none;
            color: white;
        }

        .btn-enviar:hover {
            background: #174c88;
            color: white;
        }

        .cita-nota {
            background: #eff6ff;
            border: 1px solid #d8e9ff;
            color: #315b8c;
            padding: 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .cita-emergencia {
            background: #fff1f1;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-top: 14px;
        }

        @media (max-width: 576px) {
            .cita-body {
                padding: 22px;
            }

            .cita-header {
                padding: 25px 22px;
            }

            .cita-footer .btn {
                width: 100%;
            }
        }
    </style>

    <div class="cita-page">
        <div class="cita-card">

            <div class="cita-header">
                <h2>Solicitud de cita médica</h2>
                <p>Servicio Médico Primario - Universidad Nacional del Altiplano</p>
            </div>

            <div class="cita-body">

                <div class="cita-nota">
                    <strong>Información importante:</strong>
                    Complete los siguientes datos para solicitar una atención médica.
                    Revise la fecha, hora y prioridad antes de enviar su solicitud.

                    <div class="cita-emergencia">
                        <strong>Advertencia médica:</strong>
                        Si presenta síntomas graves o una emergencia médica,
                        acuda inmediatamente a un servicio de emergencia.
                        No espere la confirmación de esta cita.
                    </div>
                </div>

                <h5 class="seccion-titulo">Datos de la atención médica</h5>

                <form action="{{ route('citas.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        {{-- ESPECIALIDAD --}}
                        <div class="col-md-6 campo-cita">
                            <label for="especialidad">Especialidad médica *</label>

                            <select class="form-select @error('especialidad') is-invalid @enderror" id="especialidad"
                                name="especialidad" required>
                                <option value="">Seleccione una especialidad</option>

                                @foreach([
                                        'Medicina General',
                                        'Odontología',
                                        'Psicología',
                                        'Obstetricia',
                                        'Nutrición',
                                        'Enfermería'
                                    ] as $especialidad)
                                    <option value="{{ $especialidad }}" {{ old('especialidad') === $especialidad ? 'selected' : '' }}>
                                        {{ $especialidad }}
                                    </option>
                                @endforeach
                            </select>

                            @error('especialidad')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="ayuda-cita">
                                Seleccione el área médica que necesita.
                            </div>
                        </div>

                        {{-- FECHA --}}
                        <div class="col-md-6 campo-cita">
                            <label for="fecha">Fecha de atención *</label>

                            <input type="date" class="form-control @error('fecha') is-invalid @enderror" id="fecha"
                                name="fecha" min="{{ date('Y-m-d') }}" value="{{ old('fecha') }}" required>

                            @error('fecha')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="ayuda-cita">
                                Elija una fecha disponible.
                            </div>
                        </div>

                        {{-- HORA --}}
                        <div class="col-md-6 campo-cita">
                            <label for="hora">Hora de atención *</label>

                            <input type="time" class="form-control @error('hora') is-invalid @enderror" id="hora"
                                name="hora" value="{{ old('hora') }}" required>

                            @error('hora')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="ayuda-cita">
                                Indique la hora en la que solicita atención.
                            </div>
                        </div>

                        {{-- PRIORIDAD --}}
                        <div class="col-md-6 campo-cita">
                            <label for="prioridad">Prioridad solicitada *</label>

                            <select class="form-select @error('prioridad') is-invalid @enderror" id="prioridad"
                                name="prioridad" required>
                                <option value="normal" {{ old('prioridad', 'normal') === 'normal' ? 'selected' : '' }}>
                                    Normal
                                </option>

                                <option value="alta" {{ old('prioridad') === 'alta' ? 'selected' : '' }}>
                                    Alta
                                </option>

                                <option value="urgente" {{ old('prioridad') === 'urgente' ? 'selected' : '' }}>
                                    Urgente
                                </option>
                            </select>

                            @error('prioridad')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="ayuda-cita">
                                Indique si considera que necesita atención prioritaria.
                                El personal médico revisará esta solicitud.
                            </div>
                        </div>

                        {{-- MOTIVO --}}
                        <div class="col-12 campo-cita">
                            <label for="motivo">Motivo de la consulta *</label>

                            <textarea class="form-control @error('motivo') is-invalid @enderror" id="motivo" name="motivo"
                                rows="4" placeholder="Describa brevemente el motivo de su consulta médica..."
                                required>{{ old('motivo') }}</textarea>

                            @error('motivo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="ayuda-cita">
                                Explique brevemente qué atención necesita.
                            </div>
                        </div>

                    </div>

                    {{-- BOTONES --}}
                    <div class="cita-footer">

                        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-cita">
                            Cancelar
                        </a>

                        <button type="submit" class="btn btn-enviar btn-cita">
                            Enviar solicitud de cita
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>

@endsection
