<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPeIP – Cambiar contraseña</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#EAF4F8] min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md">
        <h1 class="text-xl font-bold text-[#1A3A5C] mb-2">Cambio de contraseña obligatorio</h1>
        <p class="text-sm text-gray-500 mb-6">
            Es tu primer acceso. Debes establecer una contraseña segura para continuar.
        </p>

        <form method="POST" action="{{ route('password.change.update') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-xs font-semibold text-[#1A3A5C] uppercase tracking-wide mb-1">
                    Nueva contraseña
                </label>
                <input type="password" name="password" required minlength="8"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#1A3A5C]">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-xs font-semibold text-[#1A3A5C] uppercase tracking-wide mb-1">
                    Confirmar contraseña
                </label>
                <input type="password" name="password_confirmation" required minlength="8"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#1A3A5C]">
            </div>

            <button type="submit"
                class="w-full bg-[#1A3A5C] text-white font-bold py-2 rounded-lg hover:bg-[#122847] transition">
                Guardar y continuar
            </button>
        </form>
    </div>
</body>
</html>