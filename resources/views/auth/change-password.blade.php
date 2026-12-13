<!DOCTYPE html>
<html lang="es">
    <head>
        {{-- 1. Configuración básica del documento --}}
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SPeIP – Cambiar contraseña</title>

        {{-- 2. Recursos generales y estilos de esta pantalla --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link
            rel="stylesheet"
            href="{{ asset('css/change-password.css') }}?v={{ filemtime(resource_path('views/auth/change-password.blade.php')) }}-{{ filemtime(public_path('css/change-password.css')) }}"
        >
    </head>
    <body>
        {{-- 3. Contenedor principal --}}
        <div class="card">
            {{-- 3.1. Título e instrucciones --}}
            <h1>Cambio de contraseña obligatorio</h1>
            <p class="subtitle">
                Es tu primer acceso. Debes establecer una contraseña segura para continuar.
            </p>

            {{-- 3.2. Formulario de cambio de contraseña --}}
            <form method="POST" action="{{ route('password.change.update') }}">
                @csrf

                {{-- 3.2.1. Nueva contraseña --}}
                <div class="field">
                    <label for="password">Nueva contraseña</label>

                    <div class="input-wrap">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            required
                            minlength="8"
                        >

                        <button
                            type="button"
                            class="eye-btn"
                            onclick="togglePass('password', 'eye1')"
                        >
                            <svg
                                id="eye1"
                                width="18"
                                height="18"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943
                                        9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                                />
                            </svg>
                        </button>
                    </div>

                    @error('password')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 3.2.2. Confirmación de contraseña --}}
                <div class="field">
                    <label for="password_confirmation">Confirmar contraseña</label>

                    <div class="input-wrap">
                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            required
                            minlength="8"
                        >

                        <button
                            type="button"
                            class="eye-btn"
                            onclick="togglePass('password_confirmation', 'eye2')"
                        >
                            <svg
                                id="eye2"
                                width="18"
                                height="18"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943
                                        9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                                />
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- 3.2.3. Enviar el formulario --}}
                <button type="submit" class="btn-submit">
                    Guardar y continuar
                </button>
            </form>
        </div>

        {{-- 4. Mostrar u ocultar los campos de contraseña --}}
        <script>
            function togglePass(fieldId, eyeId) {
                const field = document.getElementById(fieldId);
                const eye = document.getElementById(eyeId);
                const show = field.type === 'password';

                field.type = show ? 'text' : 'password';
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
