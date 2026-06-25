<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPeIP – Cambiar contraseña</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background-color: #EAF4F8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            font-family: 'Inter', sans-serif;
            margin: 0;
        }
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(26,58,92,0.12);
            padding: 2rem;
            width: 100%;
            max-width: 420px;
        }
        h1 { color: #1A3A5C; font-size: 1.25rem; font-weight: 800; margin: 0 0 0.25rem; }
        .subtitle { color: #718096; font-size: 0.875rem; margin: 0 0 1.5rem; }
        .field { margin-bottom: 1rem; }
        label { display: block; font-size: 0.7rem; font-weight: 700; color: #1A3A5C;
                text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 0.3rem; }
        .input-wrap { position: relative; }
        input[type="password"], input[type="text"] {
            width: 100%;
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            padding: 0.55rem 2.5rem 0.55rem 0.75rem;
            font-size: 0.875rem;
            outline: none;
            box-sizing: border-box;
            transition: border-color 0.15s;
        }
        input:focus { border-color: #1A3A5C; }
        .eye-btn {
            position: absolute;
            right: 0.6rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            color: #9ca3af;
            display: flex;
            align-items: center;
        }
        .eye-btn:hover { color: #1A3A5C; }
        .error { color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem; }
        .btn-submit {
            width: 100%;
            background: #1A3A5C;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
            padding: 0.65rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 0.5rem;
            transition: background 0.15s;
        }
        .btn-submit:hover { background: #122847; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Cambio de contraseña obligatorio</h1>
        <p class="subtitle">Es tu primer acceso. Debes establecer una contraseña segura para continuar.</p>

        <form method="POST" action="{{ route('password.change.update') }}">
            @csrf

            <div class="field">
                <label for="password">Nueva contraseña</label>
                <div class="input-wrap">
                    <input type="password" name="password" id="password" required minlength="8">
                    <button type="button" class="eye-btn" onclick="togglePass('password','eye1')">
                        <svg id="eye1" width="18" height="18" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943
                                   9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Confirmar contraseña</label>
                <div class="input-wrap">
                    <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8">
                    <button type="button" class="eye-btn" onclick="togglePass('password_confirmation','eye2')">
                        <svg id="eye2" width="18" height="18" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943
                                   9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit">Guardar y continuar</button>
        </form>
    </div>

    <script>
        function togglePass(fieldId, eyeId) {
            const field = document.getElementById(fieldId);
            const eye   = document.getElementById(eyeId);
            const show  = field.type === 'password';
            field.type  = show ? 'text' : 'password';
            eye.innerHTML = show
                ? `<path stroke-linecap="round" stroke-linejoin="round"
                       d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7
                          a9.956 9.956 0 012.293-3.95M6.938 6.938A9.953 9.953 0 0112 5
                          c4.477 0 8.268 2.943 9.542 7a9.956 9.956 0 01-1.398 2.596M6.938
                          6.938L3 3m3.938 3.938l10.124 10.124"/>`
                : `<path stroke-linecap="round" stroke-linejoin="round"
                       d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                   <path stroke-linecap="round" stroke-linejoin="round"
                       d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943
                          9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>`;
        }
    </script>
</body>
</html>