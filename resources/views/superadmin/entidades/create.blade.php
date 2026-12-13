@extends('layouts.app-simple')

@push('styles')
    <link
        rel="stylesheet"
        href="{{ asset('css/modules/entidad.css') }}?v={{ filemtime(public_path('css/modules/entidad.css')) }}">
@endpush

@section('title', 'Registrar entidad')

@section('content')
<div class="mt-6 mb-4">
    <a href="{{ route('superadmin.entidades.index') }}" class="text-sm text-gray-500 hover:underline">← Volver</a>
    <h1 class="text-xl font-bold text-[#1A3A5C] mt-1">Registrar nueva entidad</h1>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-2xl">
    <form method="POST" action="{{ route('superadmin.entidades.store') }}">
        @csrf

        <div class="grid grid-cols-1 gap-4">

            <div>
                <label class="block text-xs font-semibold text-[#1A3A5C] uppercase tracking-wide mb-1">RUC (13 dígitos)</label>
                <input type="text" name="ruc" value="{{ old('ruc') }}" maxlength="13"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#1A3A5C]">
                @error('ruc')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#1A3A5C] uppercase tracking-wide mb-1">Razón social</label>
                <input type="text" name="razon_social" value="{{ old('razon_social') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#1A3A5C]">
                @error('razon_social')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#1A3A5C] uppercase tracking-wide mb-1">Tipo de entidad</label>
                <select name="tipo_entidad"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#1A3A5C]">
                    <option value="">-- Seleccione --</option>
                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo }}" {{ old('tipo_entidad') === $tipo ? 'selected' : '' }}>
                            {{ $tipo }}
                        </option>
                    @endforeach
                </select>
                @error('tipo_entidad')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#1A3A5C] uppercase tracking-wide mb-1">Correo institucional</label>
                <input type="email" name="correo_institucional" value="{{ old('correo_institucional') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#1A3A5C]">
                @error('correo_institucional')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit"
                class="bg-[#1A3A5C] text-white text-sm font-bold px-6 py-2 rounded-lg hover:bg-[#122847]">
                Registrar y asignar administrador →
            </button>
            <a href="{{ route('superadmin.entidades.index') }}"
               class="text-sm text-gray-500 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection