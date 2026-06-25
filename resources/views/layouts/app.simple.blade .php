<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPeIP – @yield('title', 'Sistema')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- TOPBAR --}}
    <nav class="bg-[#1A3A5C] text-white px-6 py-3 flex items-center justify-between shadow">
        <span class="font-bold text-lg tracking-wide">SPeIP</span>
        <div class="flex items-center gap-6 text-sm">
            <span class="opacity-75">{{ auth()->user()->nombre_completo }}</span>
            <span class="opacity-50">|</span>
            <span class="opacity-75 uppercase text-xs tracking-widest">{{ auth()->user()->rol->nombre_rol }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="underline opacity-75 hover:opacity-100">Cerrar sesión</button>
            </form>
        </div>
    </nav>

    {{-- FLASH --}}
    <div class="max-w-5xl mx-auto mt-4 px-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
    </div>

    {{-- CONTENIDO --}}
    <main class="max-w-5xl mx-auto px-4 pb-12">
        @yield('content')
    </main>

</body>
</html>