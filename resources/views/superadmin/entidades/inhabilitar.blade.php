@extends('layouts.app-simple')

@push('styles')
    <link
        rel="stylesheet"
        href="{{ asset('css/modules/entidad.css') }}?v={{ filemtime(public_path('css/modules/entidad.css')) }}">
@endpush

@section('title', 'Inhabilitar entidad')

@section('content')
<div class="mt-6 mb-4">
    <a href="{{ route('superadmin.entidades.index') }}" class="text-sm text-gray-500 hover:underline">← Volver</a>
    <h1 class="text-xl font-bold text-red-700 mt-1">Inhabilitar entidad</h1>
    <p class="text-sm text-gray-500">Esta acción desactivará la entidad y todos sus usuarios. El histórico se preserva.</p>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-2xl border border-red-200">
    <div class="mb-4 p-4 bg-red-50 rounded-lg">
        <p class="text-sm font-semibold text-red-800">{{ $entidad->razon_social }}</p>
        <p class="text-xs text-red-600">RUC: {{ $entidad->ruc }}</p>
    </div>

    <form method="POST" action="{{ route('superadmin.entidades.inhabilitar', $entidad) }}">
        @csrf

        <div class="mb-4">
            <label class="block text-xs font-semibold text-[#1A3A5C] uppercase tracking-wide mb-1">
                Motivo de inhabilitación <span class="text-red-500">*</span>
            </label>
            <textarea name="motivo_baja" rows="4" required minlength="10" maxlength="500"
                placeholder="Describa el motivo de la inhabilitación..."
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-400">{{ old('motivo_baja') }}</textarea>
            @error('motivo_baja')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex gap-3">
            <button type="submit"
                class="bg-red-600 text-white text-sm font-bold px-6 py-2 rounded-lg hover:bg-red-700">
                Confirmar inhabilitación
            </button>
            <a href="{{ route('superadmin.entidades.index') }}"
               class="text-sm text-gray-500 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection