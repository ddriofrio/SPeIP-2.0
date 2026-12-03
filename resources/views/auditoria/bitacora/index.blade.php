@extends('layouts.app-simple')

@section('title', 'Bitácora de auditoría')

@section('content')
<style>
    .audit-card{background:#fff;border-radius:14px;box-shadow:0 2px 12px rgba(26,58,92,.08);overflow:hidden}
    .audit-heading{display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;margin-bottom:1.25rem}
    .audit-heading h1{font-size:1.35rem;color:#1A3A5C;margin-bottom:.35rem}
    .audit-heading p,.audit-muted{color:#718096}
    .audit-filters{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:.85rem;background:#fff;padding:1rem;border-radius:12px;margin-bottom:1.25rem;box-shadow:0 2px 12px rgba(26,58,92,.06)}
    .audit-filters label{display:block;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#1A3A5C;margin-bottom:.35rem}
    .audit-filters input,.audit-filters select{width:100%;height:42px;padding:.55rem .7rem;border:1px solid #CBD5E1;border-radius:8px;background:#fff;color:#1A3A5C;font:inherit}
    .audit-actions{display:flex;align-items:end;gap:.5rem}
    .audit-button{height:42px;padding:0 .9rem;border:0;border-radius:8px;background:#1A3A5C;color:#fff;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;white-space:nowrap}
    .audit-button.secondary{background:#EAF0F6;color:#1A3A5C}
    .audit-table-wrap{overflow-x:auto}
    .audit-table{width:100%;border-collapse:collapse;min-width:1050px}
    .audit-table th{background:#1A3A5C;color:#fff;text-align:left;padding:.85rem .75rem;font-size:.82rem}
    .audit-table td{padding:.8rem .75rem;border-bottom:1px solid #E8EEF4;color:#334E68;font-size:.82rem;vertical-align:top}
    .audit-table tr:last-child td{border-bottom:0}
    .audit-badge{display:inline-block;border-radius:999px;padding:.2rem .5rem;background:#EAF4F8;color:#1A3A5C;font-size:.72rem;font-weight:700}
    .audit-code{font-family:ui-monospace,SFMono-Regular,Consolas,monospace;font-size:.76rem;overflow-wrap:anywhere}
    .audit-pagination{padding:1rem}
    @media(max-width:640px){.audit-heading{display:block}.audit-actions{grid-column:1/-1}}
</style>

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
                    <tr><td colspan="{{ auth()->user()->esSuperAdmin() ? 8 : 7 }}" class="audit-muted" style="text-align:center;padding:2rem">No hay eventos que coincidan con estos filtros.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($eventos->hasPages())<div class="audit-pagination">{{ $eventos->links() }}</div>@endif
</section>
@endsection
