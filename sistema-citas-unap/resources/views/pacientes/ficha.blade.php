
@extends('layouts.app')

@section('content')

<style>
    .ficha-page {
        min-height: 90vh;
        background: #f1f5fb;
        padding: 38px 16px 60px;
    }

    .ficha-container {
        max-width: 1000px;
        margin: auto;
    }

    .ficha-header {
        background: linear-gradient(120deg, #153d70, #2867a8);
        color: white;
        padding: 32px;
        border-radius: 18px;
        margin-bottom: 25px;
        box-shadow: 0 10px 28px rgba(21,61,112,.10);
    }

    .ficha-tag {
        display: inline-block;
        padding: 7px 14px;
        border-radius: 25px;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.2);
        font-size: 12px;
        margin-bottom: 13px;
    }

    .ficha-header h1 {
        font-size: 27px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .ficha-header p {
        color: #dceaff;
        margin: 0;
    }

    .ficha-card {
        background: white;
        padding: 32px;
        border-radius: 17px;
        box-shadow: 0 5px 22px rgba(20,45,90,.05);
        border: 1px solid #e8edf5;
    }

    .ficha-user {
        display: flex;
        align-items: center;
        gap: 16px;
        padding-bottom: 24px;
        margin-bottom: 25px;
        border-bottom: 1px solid #edf1f6;
    }

    .ficha-avatar {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        background: #eaf2fd;
        color: #2867a8;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 25px;
        font-weight: 800;
    }

    .ficha-user h2 {
        color: #153d70;
        font-size: 20px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .ficha-user span {
        color: #8290a3;
        font-size: 13px;
    }

    .ficha-section-title {
        color: #153d70;
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .ficha-description {
        color: #8290a3;
        font-size: 13px;
        margin-bottom: 24px;
    }

    .ficha-label {
        color: #344c68;
        font-weight: 700;
        font-size: 13px;
        margin-bottom: 9px;
    }

    .ficha-input {
        width: 100%;
        min-height: 49px;
        border: 1px solid #dfe6ef;
        border-radius: 10px;
        padding: 12px 14px;
        color: #344c68;
        background: #fbfcfe;
        outline: none;
        transition: .2s;
    }

    .ficha-input:focus {
        border-color: #2867a8;
        background: white;
        box-shadow: 0 0 0 3px rgba(40,103,168,.10);
    }

    .ficha-help {
        color: #8b98a9;
        font-size: 12px;
        margin-top: 7px;
    }

    .ficha-error {
        color: #dc3545;
        font-size: 12px;
        margin-top: 6px;
        display: block;
    }

    .ficha-actions {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 25px;
        margin-top: 25px;
        border-top: 1px solid #edf1f6;
    }

    .ficha-btn {
        border: none;
        border-radius: 10px;
        padding: 13px 21px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        cursor: pointer;
        transition: .2s;
    }

    .ficha-btn-primary {
        background: #2867a8;
        color: white;
    }

    .ficha-btn-primary:hover {
        background: #153d70;
        color: white;
    }

    .ficha-btn-light {
        background: #edf3fa;
        color: #23598e;
    }

    .ficha-btn-light:hover {
        background: #dfeaf7;
        color: #153d70;
    }

    @media(max-width: 600px) {
        .ficha-card {
            padding: 22px;
        }

        .ficha-header {
            padding: 25px;
        }

        .ficha-header h1 {
            font-size: 23px;
        }

        .ficha-actions {
            flex-direction: column-reverse;
        }

        .ficha-btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="ficha-page">
    <div class="ficha-container">

        {{-- ENCABEZADO --}}
        <div class="ficha-header">
            <span class="ficha-tag">INFORMACIÓN PERSONAL</span>

            <h1>
                {{ request()->routeIs('pacientes.ficha.edit')
                    ? 'Mi ficha de paciente'
                    : 'Editar ficha del paciente' }}
            </h1>

            <p>
                Servicio Médico Primario -
                Universidad Nacional del Altiplano
            </p>
        </div>

        {{-- MENSAJES --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Hay algunos datos que debes corregir:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="ficha-card">

            {{-- INFORMACIÓN DEL USUARIO --}}
            <div class="ficha-user">
                <div class="ficha-avatar">
                    {{ mb_strtoupper(mb_substr($paciente->name, 0, 1)) }}
                </div>

                <div>
                    <h2>{{ $paciente->name }}</h2>
                    <span>{{ $paciente->email }}</span>
                </div>
            </div>

            <h3 class="ficha-section-title">
                Datos personales y universitarios
            </h3>

            <p class="ficha-description">
                Completa o actualiza tu información para mantener
                correctamente registrada tu ficha de paciente.
            </p>

            {{-- FORMULARIO --}}
            <form action="{{ $rutaGuardar }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">

                    {{-- DNI --}}
                    <div class="col-md-6">
                        <label for="dni" class="ficha-label">
                            Documento Nacional de Identidad (DNI)
                        </label>

                        <input
                            type="text"
                            id="dni"
                            name="dni"
                            class="ficha-input"
                            value="{{ old('dni', $paciente->dni) }}"
                            maxlength="8"
                            pattern="[0-9]{8}"
                            inputmode="numeric"
                            placeholder="Ingrese su DNI"
                        >

                        <div class="ficha-help">
                            Debe contener exactamente 8 dígitos.
                        </div>

                        @error('dni')
                            <span class="ficha-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- CÓDIGO UNIVERSITARIO --}}
                    <div class="col-md-6">
                        <label for="codigo_universitario"
                               class="ficha-label">
                            Código universitario
                        </label>

                        <input
                            type="text"
                            id="codigo_universitario"
                            name="codigo_universitario"
                            class="ficha-input"
                            value="{{ old('codigo_universitario', $paciente->codigo_universitario) }}"
                            maxlength="20"
                            placeholder="Ingrese su código universitario"
                        >

                        <div class="ficha-help">
                            Código de identificación como estudiante.
                        </div>

                        @error('codigo_universitario')
                            <span class="ficha-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- TELÉFONO --}}
                    <div class="col-md-6">
                        <label for="telefono" class="ficha-label">
                            Número de teléfono
                        </label>

                        <input
                            type="tel"
                            id="telefono"
                            name="telefono"
                            class="ficha-input"
                            value="{{ old('telefono', $paciente->telefono) }}"
                            maxlength="20"
                            placeholder="Ingrese su teléfono"
                        >

                        <div class="ficha-help">
                            Número de contacto del paciente.
                        </div>

                        @error('telefono')
                            <span class="ficha-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- FECHA DE NACIMIENTO --}}
                    <div class="col-md-6">
                        <label for="fecha_nacimiento"
                               class="ficha-label">
                            Fecha de nacimiento
                        </label>

                        <input
                            type="date"
                            id="fecha_nacimiento"
                            name="fecha_nacimiento"
                            class="ficha-input"
                            value="{{ old('fecha_nacimiento', $paciente->fecha_nacimiento ? $paciente->fecha_nacimiento->format('Y-m-d') : '') }}"
                            max="{{ now()->format('Y-m-d') }}"
                        >

                        <div class="ficha-help">
                            Selecciona tu fecha de nacimiento.
                        </div>

                        @error('fecha_nacimiento')
                            <span class="ficha-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- ESCUELA PROFESIONAL --}}
                    <div class="col-12">
                        <label for="escuela_profesional"
                               class="ficha-label">
                            Escuela profesional
                        </label>

                        <input
                            type="text"
                            id="escuela_profesional"
                            name="escuela_profesional"
                            class="ficha-input"
                            value="{{ old('escuela_profesional', $paciente->escuela_profesional) }}"
                            maxlength="120"
                            placeholder="Ej. Ingeniería de Sistemas"
                        >

                        <div class="ficha-help">
                            Indica la escuela profesional a la que perteneces.
                        </div>

                        @error('escuela_profesional')
                            <span class="ficha-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                {{-- BOTONES --}}
                <div class="ficha-actions">

                    @if(request()->routeIs('pacientes.ficha.edit'))
                        <a href="{{ route('home') }}"
                           class="ficha-btn ficha-btn-light">
                            ← Volver al panel
                        </a>
                    @else
                        <a href="{{ route('pacientes.show', $paciente->id) }}"
                           class="ficha-btn ficha-btn-light">
                            ← Volver al historial
                        </a>
                    @endif

                    <button type="submit"
                            class="ficha-btn ficha-btn-primary">
                        Guardar información →
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

@endsection
