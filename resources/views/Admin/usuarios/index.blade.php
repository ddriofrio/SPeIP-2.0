@extends('layouts.app-simple')
@section('title', 'Usuarios')

@section('content')
<div class="flex items-center justify-between mt-6 mb-4">
    <div>
        <h1 class="text-xl font-bold text-[#1A3A5C]">Usuarios de {{ $entidad->razon_social }}</h1>
        <p class="text-xs text-gray-400 mt-0.5">Solo se muestran usuarios de esta entidad</p>
    </div>
    <a href="{{ route('admin.usuarios.create') }}"
       class="bg-[#1A3A5C] text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-[#122847]">
        + Nuevo usuario
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-[#1A3A5C] text-white">
            <tr>
                <th class="px-4 py-3 text-left">Cédula</th>
                <th class="px-4 py-3 text-left">Nombre completo</th>
                <th class="px-4 py-3 text-left">Correo</th>
                <th class="px-4 py-3 text-left">Rol</th>
                <th class="px-4 py-3 text-left">Estado</th>
                <th class="px-4 py-3 text-left">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($usuarios as $usuario)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-mono text-xs">{{ $usuario->cedula }}</td>
                    <td class="px-4 py-3 font-medium">{{ $usuario->nombre_completo }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $usuario->email }}</td>
                    <td class="px-4 py-3">
                        <span class="bg-blue-100 text-blue-700 text-xs px-2 py-0.5 rounded-full capitalize">
                            {{ $usuario->rol->nombre_rol }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        @if($usuario->estado)
                            <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">Activo</span>
                        @else
                            <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full">Inactivo</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.usuarios.edit', $usuario) }}"
                               class="text-xs text-yellow-600 hover:underline">Editar</a>
                            <a href="{{ route('admin.usuarios.inhabilitarForm', $usuario) }}"
                               class="text-xs text-red-600 hover:underline">Inhabilitar</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-400">
                        No hay usuarios registrados en esta entidad.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $usuarios->links() }}</div>
@endsection