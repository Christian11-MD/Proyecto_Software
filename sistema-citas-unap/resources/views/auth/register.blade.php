
@extends('layouts.app')

@section('content')

<style>
    .auth-page {
        min-height: 85vh;
        background: #f1f5fb;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 45px 15px;
    }

    .auth-card {
        width: 100%;
        max-width: 520px;
        background: white;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(20, 45, 90, .09);
    }

    .auth-header {
        background: linear-gradient(120deg, #153d70, #2867a8);
        color: white;
        text-align: center;
        padding: 30px 25px;
    }

    .auth-header h2 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .auth-header p {
        color: #dceaff;
        font-size: 14px;
        margin: 0;
    }

    .auth-body {
        padding: 32px;
    }

    .auth-label {
        color: #263f5d;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .auth-input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #dce3ed;
        border-radius: 10px;
        background: #fbfcfe;
        transition: .3s;
    }

    .auth-input:focus {
        border-color: #2867a8;
        box-shadow: 0 0 0 3px rgba(40, 103, 168, .12);
        outline: none;
    }

    .auth-group {
        margin-bottom: 18px;
    }

    .auth-button {
        width: 100%;
        padding: 13px;
        border: none;
        border-radius: 10px;
        background: #2867a8;
        color: white;
        font-weight: 600;
        transition: .3s;
    }

    .auth-button:hover {
        background: #153d70;
    }

    .auth-footer {
        text-align: center;
        margin-top: 22px;
        color: #64748b;
        font-size: 14px;
    }

    .auth-footer a {
        color: #2867a8;
        font-weight: 600;
        text-decoration: none;
    }
</style>

<div class="auth-page">
    <div class="auth-card">

        <div class="auth-header">
            <img src="{{ asset('logo_servicio.jpg') }}" alt="Servicio Médico Primario" style="width:64px; height:64px; object-fit:cover; border-radius:14px; margin:0 auto 10px; display:block; box-shadow:0 4px 12px rgba(0,0,0,0.12);">
            <h2>Crear una cuenta</h2>
            <p>Servicio Médico Primario - Universidad Nacional del Altiplano</p>
        </div>

        <div class="auth-body">

            <h5 class="text-center mb-4" style="color:#153d70;">
                Registro de usuario
            </h5>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="auth-group">
                    <label for="name" class="auth-label">
                        Nombre completo
                    </label>

                    <input
                        id="name"
                        type="text"
                        class="auth-input @error('name') is-invalid @enderror"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Ingrese su nombre completo"
                        required
                        autocomplete="name"
                        autofocus
                    >

                    @error('name')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="auth-group">
                    <label for="email" class="auth-label">
                        Correo electrónico
                    </label>

                    <input
                        id="email"
                        type="email"
                        class="auth-input @error('email') is-invalid @enderror"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="ejemplo@correo.com"
                        required
                        autocomplete="email"
                    >

                    @error('email')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="auth-group">
                    <label for="password" class="auth-label">
                        Contraseña
                    </label>

                    <input
                        id="password"
                        type="password"
                        class="auth-input @error('password') is-invalid @enderror"
                        name="password"
                        placeholder="Ingrese una contraseña"
                        required
                        autocomplete="new-password"
                    >

                    @error('password')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="auth-group">
                    <label for="password-confirm" class="auth-label">
                        Confirmar contraseña
                    </label>

                    <input
                        id="password-confirm"
                        type="password"
                        class="auth-input"
                        name="password_confirmation"
                        placeholder="Repita su contraseña"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="auth-button">
                    Crear cuenta →
                </button>

            </form>

            <div class="auth-footer">
                ¿Ya tienes una cuenta?
                <a href="{{ route('login') }}">Inicia sesión</a>
            </div>

        </div>
    </div>
</div>

@endsection

