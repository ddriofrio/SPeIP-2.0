<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPeIP – Iniciar Sesión</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Dancing+Script:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}?v={{ filemtime(resource_path('views/auth/login.blade.php')) }}-{{ filemtime(public_path('css/login.css')) }}">
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">

        {{-- ── PANEL IZQUIERDO ── --}}
        <div class="panel-left">
            <div class="left-top">
                <p class="left-brand">SNP · Ecuador 2026</p>

                <h1 class="left-title">
                    <span class="gold">SPe</span>IP
                </h1>
                <span class="left-script">Planificación Pública</span>

                <ul class="left-bullets">
                    <li>
                        <span class="bullet-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                            </svg>
                        </span>
                        <span>Registra tus proyectos de inversión pública de forma segura y centralizada.</span>
                    </li>
                    <li>
                        <span class="bullet-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2h-1V1h-2zm3 18H5V8h14v11z"/>
                            </svg>
                        </span>
                        <span>Alinea tus objetivos institucionales al Plan Nacional de Desarrollo y la Agenda 2030.</span>
                    </li>
                    <li>
                        <span class="bullet-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6h-6z"/>
                            </svg>
                        </span>
                        <span>Monitorea el avance de cada entidad con trazabilidad completa a nivel nacional.</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- ── PANEL DERECHO ── --}}
        <div class="panel-right">
            <div class="right-header">
                <p class="right-eyebrow">Acceso al sistema</p>
                <h2 class="right-title">Iniciar sesión</h2>
            </div>

            {{-- Session Status --}}
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label" for="email">Correo electrónico</label>
                    <input
                        id="email"
                        class="form-input"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="usuario@entidad.gob.ec"
                        required
                        autofocus
                        autocomplete="username"
                    >
                    @error('email')
                        <p class="error-msg">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label class="form-label" for="password">Contraseña</label>
                    <input
                        id="password"
                        class="form-input"
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        autocomplete="current-password"
                    >
                    @error('password')
                        <p class="error-msg">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-submit">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                        <polyline points="10 17 15 12 10 7"/>
                        <line x1="15" y1="12" x2="3" y2="12"/>
                    </svg>
                    Ingresar
                </button>

                {{-- Support notice --}}
                <div class="support-notice">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                    </svg>
                    <p>
                        ¿Olvidaste tu contraseña? Contacta a soporte técnico en
                        <a href="mailto:soporte@snp.ec">soporte@snp.ec</a>
                        para solicitar el restablecimiento.
                    </p>
                </div>

            </form>
        </div>

    </div>
</div>
</body>
</html>
