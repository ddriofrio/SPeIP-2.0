@extends('layouts.app-simple')

@section('title', 'Bitácora de auditoría')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/bitacora.css') }}?v={{ filemtime(public_path('css/bitacora.css')) }}">
@endpush

@section('content')

<div class="audit-heading">
    <div>
        <h1>Bitácora de auditoría</h1>
        <p>Registro de accesos y acciones realizadas en el sistema.</p>
    </div>
    <span class="audit-muted">{{ $eventos->total() }} evento(s)</span>
</div>

<form method="GET" action="{{ route('auditoria.bitacora.index') }}" class="audit-filters">
    @if(auth()->user()->esSuperAdmin())
        <div>
            <label for="entidad_id">Entidad</label>
            <select id="entidad_id" name="entidad_id">
                <option value="">Todas las entidades</option>
                @foreach($entidades as $entidad)
                    <option value="{{ $entidad->id }}" @selected(request('entidad_id') == $entidad->id)>{{ $entidad->razon_social }}</option>
                @endforeach
            </select>
        </div>
    @endif
    <div>
        <label for="usuario_id">Usuario</label>
        <select id="usuario_id" name="usuario_id">
            <option value="">Todos</option>
            @foreach($usuarios as $usuario)
                <option value="{{ $usuario->id }}" @selected(request('usuario_id') == $usuario->id)>{{ $usuario->nombre_completo }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="modulo">Módulo</label>
        <select id="modulo" name="modulo">
            <option value="">Todos</option>
            @foreach($modulos as $modulo)
                <option value="{{ $modulo }}" @selected(request('modulo') === $modulo)>{{ ucfirst($modulo) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="accion">Acción</label>
        <select id="accion" name="accion">
            <option value="">Todas</option>
            @foreach(['inicio de sesión', 'cierre de sesión', 'consultar', 'crear o enviar', 'actualizar', 'eliminar'] as $accion)
                <option value="{{ $accion }}" @selected(request('accion') === $accion)>{{ ucfirst($accion) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="desde">Desde</label>
        <input id="desde" type="date" name="desde" value="{{ request('desde') }}">
    </div>
    <div>
        <label for="hasta">Hasta</label>
        <input id="hasta" type="date" name="hasta" value="{{ request('hasta') }}">
    </div>
    <div>
        <label for="valor">Buscar</label>
        <input id="valor" name="valor" value="{{ request('valor') }}" placeholder="Usuario, ruta o IP">
    </div>
    <div class="audit-actions">
        <button class="audit-button" type="submit">Filtrar</button>
        <a class="audit-button secondary" href="{{ route('auditoria.bitacora.index') }}">Limpiar</a>
    </div>
</form>

<section class="audit-card">
    <div class="audit-table-wrap">
        <table class="audit-table">
            <thead>
                <tr>
                    <th>Fecha y hora</th>
                    <th>Usuario</th>
                    @if(auth()->user()->esSuperAdmin())<th>Entidad</th>@endif
                    <th>Módulo</th>
                    <th>Acción</th>
                    <th>Ruta</th>
                    <th>Respuesta</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($eventos as $evento)
                    <tr>
                        <td>{{ $evento->created_at->format('d/m/Y H:i:s') }}</td>
                        <td>{{ $evento->usuario?->nombre_completo ?? 'Usuario eliminado' }}<br><span class="audit-muted">{{ $evento->usuario?->email ?? '—' }}</span></td>
                        @if(auth()->user()->esSuperAdmin())<td>{{ $evento->entidad?->razon_social ?? 'Sistema' }}</td>@endif
                        <td><span class="audit-badge">{{ ucfirst($evento->modulo) }}</span></td>
                        <td>{{ ucfirst($evento->accion) }}<br><span class="audit-muted">{{ $evento->metodo_http }}</span></td>
                        <td class="audit-code">{{ $evento->ruta ?? $evento->url }}</td>
                        <td>{{ $evento->codigo_respuesta }}</td>
                        <td class="audit-code">{{ $evento->ip ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="{{ auth()->user()->esSuperAdmin() ? 8 : 7 }}" class="audit-muted empty-state" >No hay eventos que coincidan con estos filtros.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($eventos->hasPages())<div class="audit-pagination">{{ $eventos->links() }}</div>@endif
</section>
@endsection
