@extends('layouts.app-simple')
@section('title', 'Entidades')

@section('content')
<div class="flex items-center justify-between mt-6 mb-4">
    <h1 class="text-xl font-bold text-[#1A3A5C]">Entidades registradas</h1>
    <a href="{{ route('superadmin.entidades.create') }}"
       class="bg-[#1A3A5C] text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-[#122847]">
        + Nueva entidad
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-[#1A3A5C] text-white">
            <tr>
                <th class="px-4 py-3 text-left">RUC</th>
                <th class="px-4 py-3 text-left">Razón social</th>
                <th class="px-4 py-3 text-left">Tipo</th>
                <th class="px-4 py-3 text-left">Administrador</th>
                <th class="px-4 py-3 text-left">Estado</th>
                <th class="px-4 py-3 text-left">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($entidades as $entidad)
                @php $admin = $entidad->usuarios->first(); @endphp
                <tr class="hover:bg-gray-50 {{ $entidad->trashed() ? 'opacity-50' : '' }}">
                    <td class="px-4 py-3 font-mono text-xs">{{ $entidad->ruc }}</td>
                    <td class="px-4 py-3 font-medium">{{ $entidad->razon_social }}</td>
                    <td class="px-4 py-3 text-gray-500 text-xs">{{ $entidad->tipo_entidad }}</td>
                    <td class="px-4 py-3">
                        @if($admin)
                            <span class="text-[#1A3A5C] font-medium">{{ $admin->nombre_completo }}</span>
                        @else
                            <span class="text-orange-500 text-xs font-semibold">Sin administrador</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($entidad->trashed())
                            <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full">Inhabilitada</span>
                        @elseif($entidad->estado)
                            <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">Activa</span>
                        @else
                            <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-full">Inactiva</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @unless($entidad->trashed())
                            <div class="flex gap-2">
                                <a href="{{ route('superadmin.entidades.show', $entidad) }}"
                                   class="text-xs text-blue-600 hover:underline">Ver</a>
                                <a href="{{ route('superadmin.entidades.edit', $entidad) }}"
                                   class="text-xs text-yellow-600 hover:underline">Editar</a>
                                @if(!$admin)
                                    <a href="{{ route('superadmin.entidades.crearAdmin', $entidad) }}"
                                       class="text-xs text-green-600 hover:underline">Asignar admin</a>
                                @endif
                                <a href="{{ route('superadmin.entidades.inhabilitarForm', $entidad) }}"
                                   class="text-xs text-red-600 hover:underline">Inhabilitar</a>
                            </div>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-400">
                        No hay entidades registradas aún.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $entidades->links() }}</div>
@endsection