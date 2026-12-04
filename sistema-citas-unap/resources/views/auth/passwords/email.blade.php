@extends('layouts.app')

@section('content')

<style>
    .auth-page {
        background: #f1f5fb;
        min-height: calc(100vh - 75px);
        padding: 40px 15px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .auth-card {
        background: #ffffff;
        border: 1px solid #e7edf5;
        border-radius: 18px;
        width: 100%;
        max-width: 520px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(21, 61, 112, 0.08);
    }

    .auth-header {
        background: linear-gradient(135deg, #153d70, #2365ae);
        color: #ffffff;
        text-align: center;
        padding: 36px 25px;
    }

    .auth-icon {
        font-size: 38px;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 12px;
        display: inline-block;
    }

    .auth-header h2 {
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .auth-header p {
        color: #dceaff;
        font-size: 14px;
        margin: 0;
    }

    .auth-body {
        padding: 34px 36px 38px;
    }

    .auth-subtitle {
        text-align: center;
        color: #193b64;
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .auth-desc {
        text-align: center;
        color: #718096;
        font-size: 13px;
        margin-bottom: 24px;
    }

    .auth-label {
        color: #193b64;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .auth-input {
        border: 1px solid #dce5f0;
        border-radius: 11px;
        padding: 13px 16px;
        font-size: 14px;
        color: #334155;
        transition: border-color .2s, box-shadow .2s;
    }

    .auth-input::placeholder {
        color: #94a3b8;
    }

    .auth-input:focus {
        border-color: #2365ae;
        box-shadow: 0 0 0 3px rgba(35, 101, 174, 0.14);
    }

    .auth-btn {
        background: #2365ae;
        border: none;
        border-radius: 11px;
        color: #ffffff;
        font-size: 15px;
        font-weight: 700;
        padding: 13px;
        width: 100%;
        transition: background .2s;
    }

    .auth-btn:hover {
        background: #174c88;
        color: #ffffff;
    }

    .auth-link {
        color: #2365ae;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .auth-link:hover {
        text-decoration: underline;
        color: #153d70;
    }

    @media (max-width: 576px) {
        .auth-body {
            padding: 26px 22px 30px;
        }
    }
</style>

<div class="auth-page">
    <div class="auth-card">

        <div class="auth-header">
            <div class="auth-icon">✚</div>
            <h2>Recuperar contraseña</h2>
            <p>Servicio Médico Primario - Universidad Nacional del Altiplano</p>
        </div>

        <div class="auth-body">
            <h4 class="auth-subtitle">Restablecimiento de acceso</h4>
            <p class="auth-desc">
                Ingresa tu correo electrónico registrado y te enviaremos un enlace para restablecer tu contraseña.
            </p>

            @if (session('status'))
                <div class="alert alert-success rounded-3 small" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-4">
                    <label for="email" class="form-label auth-label">Correo electrónico</label>
                    <input id="email"
                           type="email"
                           class="form-control auth-input @error('email') is-invalid @enderror"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="ejemplo@correo.com"
                           required
                           autocomplete="email"
                           autofocus>

                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <button type="submit" class="btn auth-btn mb-3">
                    Enviar enlace de recuperación
                </button>

                <div class="text-center small text-muted">
                    <a href="{{ route('login') }}" class="auth-link">← Volver a iniciar sesión</a>
                </div>
            </form>
        </div>

    </div>
</div>

@endsection
