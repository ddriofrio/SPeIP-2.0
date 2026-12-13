@extends('layouts.app-simple')

@push('styles')
    <link
        rel="stylesheet"
        href="{{ asset('css/modules/usuario.css') }}?v={{ filemtime(public_path('css/modules/usuario.css')) }}">
@endpush

@section('title', 'Usuarios')

@section('content')

{{-- BARRA DE BÚSQUEDA CON SELECTOR DE CRITERIO --}}
<div class="filter-panel">
    <form method="GET" action="{{ route('admin.usuarios.index') }}">
        <div class="filter-row">

            <div class="field-min-medium">
                <label class="form-label">
                    Buscar por
                </label>
                <select name="criterio" id="criterio" onchange="actualizarCampo()"
                     class="form-select">
                    <option value="nombre" {{ request('criterio', 'nombre') === 'nombre' ? 'selected' : '' }}>Nombre / Apellido</option>
                    <option value="cedula" {{ request('criterio') === 'cedula' ? 'selected' : '' }}>Cédula</option>
                    <option value="rol"    {{ request('criterio') === 'rol'    ? 'selected' : '' }}>Rol</option>
                    <option value="estado" {{ request('criterio') === 'estado' ? 'selected' : '' }}>Estado</option>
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

            <div id="campo-rol" class="filter-field filter-field--hidden">
                <label class="form-label">
                    Selecciona el rol
                </label>
                <select name="rol_id"
                     class="form-select">
                    <option value="">-- Todos --</option>
                    @foreach($roles as $rol)
                        <option value="{{ $rol->id }}" {{ request('rol_id') == $rol->id ? 'selected' : '' }}>
                            {{ ucwords(str_replace('_', ' ', $rol->nombre_rol)) }}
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
                <a class="button-filter-reset" href="{{ route('admin.usuarios.index') }}">Limpiar</a>
            </div>

        </div>
    </form>
</div>

{{-- Encabezado y acción principal del módulo --}}
<div class="page-heading compact">
    <div>
        <h2>Usuarios de {{ $entidad->razon_social }}</h2>
        <p>{{ $usuarios->total() }} usuario(s) encontrado(s)</p>
    </div>
    <a class="usuario-index__create-button" href="{{ route('admin.usuarios.create') }}">
        + Nuevo usuario
    </a>
</div>

<div class="surface-table">
    <table class="table-base usuario-index__table">
        <thead>
            <tr class="table-head-row">
                <th class="table-heading-cell">Cédula</th>
                <th class="table-heading-cell">Nombre completo</th>
                <th class="table-heading-cell">Correo</th>
                <th class="table-heading-cell">Rol</th>
                <th class="table-heading-cell">Estado</th>
                <th class="table-heading-cell">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($usuarios as $usuario)
                <tr class="usuario-index__row {{ $usuario->trashed() ? 'usuario-index__row--disabled' : '' }}">
                    <td class="table-cell-secondary table-cell-code usuario-index__cedula">{{ $usuario->cedula }}</td>
                    <td class="table-cell-primary usuario-index__identity">{{ $usuario->nombre_completo }}</td>
                    <td class="table-cell-muted-padded">{{ $usuario->email }}</td>
                    <td class="table-cell-padding">
                        <span class="usuario-index__role-label">
                            {{ ucwords(str_replace('_', ' ', $usuario->rol->nombre_rol)) }}
                        </span>
                    </td>
                    <td class="table-cell-padding">
                        @if($usuario->trashed())
                            <span class="status-badge-danger">Inhabilitado</span>
                        @elseif($usuario->estado)
                            <span class="status-badge-success">Activo</span>
                        @else
                            <span class="status-badge-neutral">Inactivo</span>
                        @endif
                    </td>
                    <td class="table-cell-padding">
                        @unless($usuario->trashed())
                            <div class="usuario-index__actions">
                                <a href="{{ route('admin.usuarios.show', $usuario) }}" class="usuario-index__action usuario-index__action--view">Ver</a>
                                <a href="{{ route('admin.usuarios.edit', $usuario) }}" class="usuario-index__action usuario-index__action--edit">Editar</a>
                                <a href="{{ route('admin.usuarios.inhabilitarForm', $usuario) }}" class="usuario-index__action usuario-index__action--disable">Inhabilitar</a>
                            </div>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-state">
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
        document.getElementById('campo-rol').style.display    = 'none';
        document.getElementById('campo-estado').style.display = 'none';

        if (criterio === 'nombre' || criterio === 'cedula') {
            document.getElementById('campo-texto').style.display = 'flex';
            document.getElementById('campo-texto').style.flexDirection = 'column';
            document.getElementById('campo-texto').style.flex = '1';
            document.querySelector('#campo-texto input').placeholder =
                criterio === 'cedula' ? 'Escribe la cédula...' : 'Escribe nombre o apellido...';
        } else if (criterio === 'rol') {
            document.getElementById('campo-rol').style.display = 'flex';
            document.getElementById('campo-rol').style.flexDirection = 'column';
            document.getElementById('campo-rol').style.flex = '1';
        } else if (criterio === 'estado') {
            document.getElementById('campo-estado').style.display = 'flex';
            document.getElementById('campo-estado').style.flexDirection = 'column';
            document.getElementById('campo-estado').style.flex = '1';
        }
    }
    document.addEventListener('DOMContentLoaded', actualizarCampo);
</script>
@endsection
