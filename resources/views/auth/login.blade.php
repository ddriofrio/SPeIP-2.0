<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPeIP – Iniciar Sesión</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Dancing+Script:wght@600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:    #1A3A5C;
            --navy-dark: #122847;
            --teal-bg: #EAF4F8;
            --gold:    #C8922A;
            --white:   #FFFFFF;
            --text:    #2D3748;
            --muted:   #718096;
            --border:  rgba(26,58,92,0.15);
        }

        html, body {
            height: 100%;
            font-family: 'Inter', sans-serif;
            background: var(--teal-bg);
            color: var(--text);
        }

        /* ── WRAPPER ── */
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        /* ── CARD ── */
        .login-card {
            display: flex;
            width: 100%;
            max-width: 900px;
            min-height: 520px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 64px rgba(26,58,92,0.18);
        }

        /* ── LEFT PANEL ── */
        .panel-left {
            flex: 1;
            background: var(--navy);
            padding: 52px 44px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        /* Blob decorativo */
        .panel-left::before {
            content: '';
            position: absolute;
            bottom: -80px; left: -80px;
            width: 320px; height: 320px;
            border-radius: 50%;
            background: rgba(200,146,42,0.12);
            pointer-events: none;
        }

        .panel-left::after {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 240px; height: 240px;
            border-radius: 50%;
            background: rgba(59,124,196,0.15);
            pointer-events: none;
        }

        .left-top { position: relative; z-index: 2; }

        .left-brand {
            font-size: 13px;
            font-weight: 600;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 32px;
        }

        .left-title {
            font-size: clamp(2.8rem, 5vw, 4rem);
            font-weight: 800;
            color: var(--white);
            line-height: 1;
            letter-spacing: -0.03em;
            margin-bottom: 6px;
        }

        .left-title .gold { color: var(--gold); }

        .left-script {
            font-family: 'Dancing Script', cursive;
            font-size: 1.5rem;
            color: rgba(200,146,42,0.8);
            display: block;
            margin-bottom: 28px;
        }

        .left-divider {
            width: 36px;
            height: 3px;
            background: var(--gold);
            border-radius: 2px;
            margin-bottom: 24px;
        }

        .left-bullets {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .left-bullets li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            color: rgba(255,255,255,0.78);
            font-size: 14px;
            line-height: 1.55;
        }

        .bullet-icon {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: rgba(200,146,42,0.18);
            border: 1px solid rgba(200,146,42,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .bullet-icon svg {
            width: 14px; height: 14px;
            fill: var(--gold);
        }

        /* ── RIGHT PANEL ── */
        .panel-right {
            width: 380px;
            flex-shrink: 0;
            background: var(--white);
            padding: 52px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right-header {
            margin-bottom: 32px;
        }

        .right-eyebrow {
            font-size: 11px;
            font-weight: 700;
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 0.12em;
            margin-bottom: 8px;
        }

        .right-title {
            font-size: 26px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.02em;
        }

        /* ── FORM ── */
        .form-group { margin-bottom: 18px; }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: 0.07em;
            margin-bottom: 7px;
        }

        .form-input {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background: #F8FAFC;
            transition: border-color 0.18s, box-shadow 0.18s;
            outline: none;
        }

        .form-input:focus {
            border-color: var(--navy);
            box-shadow: 0 0 0 3px rgba(26,58,92,0.1);
            background: var(--white);
        }

        .form-input::placeholder { color: #A0AEC0; }

        /* Remember me */
        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
        }

        .remember-row input[type="checkbox"] {
            width: 15px; height: 15px;
            accent-color: var(--navy);
            cursor: pointer;
        }

        .remember-row label {
            font-size: 13px;
            color: var(--muted);
            cursor: pointer;
        }

        /* Submit */
        .btn-submit {
            width: 100%;
            padding: 13px;
            background: var(--navy);
            color: var(--white);
            font-size: 15px;
            font-weight: 700;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            letter-spacing: 0.02em;
            transition: background 0.18s, transform 0.15s, box-shadow 0.18s;
            box-shadow: 0 4px 16px rgba(26,58,92,0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: 'Inter', sans-serif;
        }

        .btn-submit svg { width: 17px; height: 17px; }

        .btn-submit:hover {
            background: var(--navy-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 22px rgba(26,58,92,0.35);
        }

        .btn-submit:active { transform: translateY(0); }

        /* Support notice */
        .support-notice {
            margin-top: 22px;
            padding: 13px 16px;
            background: rgba(234,244,248,0.8);
            border: 1px solid rgba(26,58,92,0.12);
            border-radius: 10px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }

        .support-notice svg {
            width: 16px; height: 16px;
            fill: var(--navy);
            flex-shrink: 0;
            margin-top: 1px;
        }

        .support-notice p {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.6;
        }

        .support-notice a {
            color: var(--navy);
            font-weight: 600;
            text-decoration: none;
        }

        .support-notice a:hover { text-decoration: underline; }

        /* Validation errors */
        .error-msg {
            font-size: 12px;
            color: #E53E3E;
            margin-top: 5px;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 700px) {
            .login-card { flex-direction: column; max-width: 420px; }
            .panel-left { padding: 36px 28px; }
            .panel-right { width: 100%; padding: 36px 28px; }
            .left-title { font-size: 2.4rem; }
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">

        {{-- ── PANEL IZQUIERDO ── --}}
        <div class="panel-left">
            <div class="left-top">
                <p class="left-brand">SNP · Ecuador</p>

                <h1 class="left-title">
                    <span class="gold">SPe</span>IP
                </h1>
                <span class="left-script">Planificación Pública</span>

                <div class="left-divider"></div>

                <ul class="left-bullets">
                    <li>
                        <span class="bullet-icon">
                            <svg viewBox="0 0 24 24"><path d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                        </span>
                        <span>Registra tus proyectos de inversión pública de forma segura y centralizada.</span>
                    </li>
                    <li>
                        <span class="bullet-icon">
                            <svg viewBox="0 0 24 24"><path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2h-1V1h-2zm3 18H5V8h14v11z"/></svg>
                        </span>
                        <span>Alinea tus objetivos institucionales al Plan Nacional de Desarrollo y la Agenda 2030.</span>
                    </li>
                    <li>
                        <span class="bullet-icon">
                            <svg viewBox="0 0 24 24"><path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6h-6z"/></svg>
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

                {{-- Remember me --}}
                <div class="remember-row">
                    <input id="remember_me" type="checkbox" name="remember">
                    <label for="remember_me">Mantener sesión iniciada</label>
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