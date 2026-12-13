@extends('layouts.app-simple')

@push('styles')
    <link
        rel="stylesheet"
        href="{{ asset('css/modules/usuario.css') }}?v={{ filemtime(public_path('css/modules/usuario.css')) }}">
@endpush

@section('title', 'Usuarios del sistema')

@section('content')

{{-- BARRA DE BÚSQUEDA --}}
<div class="filter-panel">
    <form method="GET" action="{{ route('superadmin.usuarios.index') }}">
        <div class="filter-row">

            <div class="field-min-medium">
                <label class="form-label">
                    Buscar por
                </label>
                <select name="criterio" id="criterio" onchange="actualizarCampo()"
                     class="form-select">
                    <option value="nombre"  {{ request('criterio', 'nombre') === 'nombre'  ? 'selected' : '' }}>Nombre / Apellido</option>
                    <option value="cedula"  {{ request('criterio') === 'cedula'             ? 'selected' : '' }}>Cédula</option>
                    <option value="entidad" {{ request('criterio') === 'entidad'            ? 'selected' : '' }}>Entidad</option>
                    <option value="estado"  {{ request('criterio') === 'estado'             ? 'selected' : '' }}>Estado</option>
                </select>
            </div>

            <div id="campo-texto" class="filter-field">
                <label class="form-label">
                    Valor a buscar
                </label>
                <input type="text" name="valor" value="{{ request('valor') }}"
                    placeholder="Escribe aquí..."
                     class="form-control form-control--compact">
            </div>

            <div id="campo-entidad" class="filter-field filter-field--hidden">
                <label class="form-label">
                    Selecciona la entidad
                </label>
                <select name="entidad_id"
                     class="form-select">
                    <option value="">-- Todas --</option>
                    @foreach($entidades as $entidad)
                        <option value="{{ $entidad->id }}" {{ request('entidad_id') == $entidad->id ? 'selected' : '' }}>
                            {{ $entidad->razon_social }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="campo-estado" class="filter-field filter-field--hidden">
                <label class="form-label">
                    Selecciona el estado
                </label>
                <select name="estado"
                     class="form-select">
                    <option value="">-- Todos --</option>
                    <option value="activo"       {{ request('estado') === 'activo'       ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo"     {{ request('estado') === 'inactivo'     ? 'selected' : '' }}>Inactivo</option>
                    <option value="inhabilitado" {{ request('estado') === 'inhabilitado' ? 'selected' : '' }}>Inhabilitado</option>
                </select>
            </div>

            <div class="filter-actions" role="group" aria-label="Acciones de búsqueda">
                <button class="button-primary button-primary--compact" type="submit">Buscar</button>
                <a class="button-filter-reset" href="{{ route('superadmin.usuarios.index') }}">Limpiar</a>
            </div>

        </div>
    </form>
</div>

{{-- RESULTADO --}}
<div class="usuario-index__summary">
    <p class="usuario-index__result-count">
        {{ $usuarios->total() }} usuario(s) encontrado(s)
    </p>
</div>

<div class="surface-table">
    <table class="table-base usuario-index__table">
        <thead>
            <tr class="table-head-row">
                <th class="table-heading-cell">Nombre completo</th>
                <th class="table-heading-cell">Cédula</th>
                <th class="table-heading-cell">Correo</th>
                <th class="table-heading-cell">Rol</th>
                <th class="table-heading-cell">Entidad</th>
                <th class="table-heading-cell">Estado</th>
                <th class="table-heading-cell">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($usuarios as $usuario)
                <tr class="usuario-index__row {{ $usuario->trashed() ? 'usuario-index__row--disabled' : '' }}">
                    <td class="table-cell-primary usuario-index__identity">
                        {{ $usuario->nombre_completo }}
                    </td>
                    <td class="table-cell-secondary table-cell-code usuario-index__cedula">
                        {{ $usuario->cedula }}
                    </td>
                    <td class="table-cell-muted-padded">
                        {{ $usuario->email }}
                    </td>
                    <td class="table-cell-padding">
                        <span class="usuario-index__role-badge">
                            {{ str_replace('_', ' ', $usuario->rol->nombre_rol) }}
                        </span>
                    </td>
                    <td class="table-cell-secondary">
                        {{ $usuario->entidad->razon_social ?? '—' }}
                    </td>
                    <td class="table-cell-padding">
                        @if($usuario->trashed())
                            <span class="status-badge-danger">
                                Inhabilitado
                            </span>
                        @elseif($usuario->estado)
                            <span class="status-badge-success">
                                Activo
                            </span>
                        @else
                            <span class="status-badge-neutral">
                                Inactivo
                            </span>
                        @endif
                    </td>
                    <td class="table-cell-padding">
                        @unless($usuario->trashed())
                            <form action="{{ route('superadmin.usuarios.resetPassword', $usuario) }}" method="POST"
                                  onsubmit="return confirm('¿Restablecer la contraseña de {{ $usuario->nombre_completo }} a Clave123?');">
                                @csrf
                                <button type="submit" class="button-text-purple">
                                    Resetear clave
                                </button>
                            </form>
                        @else
                            <span class="usuario-index__unavailable-action">—</span>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        No se encontraron usuarios con los filtros aplicados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination-spacing">{{ $usuarios->appends(request()->query())->links() }}</div>

<script>
    function actualizarCampo() {
        const criterio = document.getElementById('criterio').value;
        document.getElementById('campo-texto').style.display  = 'none';
        document.getElementById('campo-entidad').style.display = 'none';
        document.getElementById('campo-estado').style.display  = 'none';

        if (criterio === 'nombre' || criterio === 'cedula') {
            document.getElementById('campo-texto').style.display = 'flex';
            document.getElementById('campo-texto').style.flexDirection = 'column';
            document.getElementById('campo-texto').style.flex = '1';
            document.querySelector('#campo-texto input').placeholder =
                criterio === 'cedula' ? 'Escribe la cédula...' : 'Escribe nombre o apellido...';
        } else if (criterio === 'entidad') {
            document.getElementById('campo-entidad').style.display = 'flex';
            document.getElementById('campo-entidad').style.flexDirection = 'column';
            document.getElementById('campo-entidad').style.flex = '1';
        } else if (criterio === 'estado') {
            document.getElementById('campo-estado').style.display = 'flex';
            document.getElementById('campo-estado').style.flexDirection = 'column';
            document.getElementById('campo-estado').style.flex = '1';
        }
    }
    document.addEventListener('DOMContentLoaded', actualizarCampo);
</script>
@endsection
