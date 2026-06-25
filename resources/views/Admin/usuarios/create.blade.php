@extends('layouts.app-simple')
@section('title', 'Nuevo usuario')

@section('content')
<div class="mt-6 mb-4">
    <a href="{{ route('admin.usuarios.index') }}" class="text-sm text-gray-500 hover:underline">← Volver</a>
    <h1 class="text-xl font-bold text-[#1A3A5C] mt-1">Registrar nuevo usuario</h1>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-2xl">
    <form method="POST" action="{{ route('admin.usuarios.store') }}">
        @csrf

        <div class="grid grid-cols-2 gap-4">

            <div>
                <label class="block text-xs font-semibold text-[#1A3A5C] uppercase tracking-wide mb-1">Cédula</label>
                <input type="text" name="cedula" value="{{ old('cedula') }}" maxlength="10"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#1A3A5C]">
                @error('cedula')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#1A3A5C] uppercase tracking-wide mb-1">Rol</label>
                <select name="rol_id"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#1A3A5C]">
                    <option value="">-- Seleccione --</option>
                    @foreach($roles as $rol)
                        <option value="{{ $rol->id }}" {{ old('rol_id') == $rol->id ? 'selected' : '' }}>
                            {{ ucfirst($rol->nombre_rol) }}
                        </option>
                    @endforeach
                </select>
                @error('rol_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#1A3A5C] uppercase tracking-wide mb-1">Nombres</label>
                <input type="text" name="nombres" value="{{ old('nombres') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#1A3A5C]">
                @error('nombres')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#1A3A5C] uppercase tracking-wide mb-1">Apellidos</label>
                <input type="text" name="apellidos" value="{{ old('apellidos') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#1A3A5C]">
                @error('apellidos')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#1A3A5C] uppercase tracking-wide mb-1">Correo</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#1A3A5C]">
                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#1A3A5C] uppercase tracking-wide mb-1">Teléfono</label>
                <input type="text" name="telefono" value="{{ old('telefono') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#1A3A5C]">
            </div>

            <div class="col-span-2">
                <label class="block text-xs font-semibold text-[#1A3A5C] uppercase tracking-wide mb-1">Cargo</label>
                <input type="text" name="cargo" value="{{ old('cargo') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#1A3A5C]">
                @error('cargo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

        </div>

        <p class="text-xs text-gray-400 mt-4">Se generará una contraseña temporal automáticamente.</p>

        <div class="mt-6 flex gap-3">
            <button type="submit"
                class="bg-[#1A3A5C] text-white text-sm font-bold px-6 py-2 rounded-lg hover:bg-[#122847]">
                Registrar usuario
            </button>
            <a href="{{ route('admin.usuarios.index') }}"
               class="text-sm text-gray-500 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection