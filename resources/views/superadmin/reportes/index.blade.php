@extends('layouts.app-simple')
@section('title', 'Reportes')

@section('content')

<div style="margin-bottom:1.25rem;">
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;">Reportes</h2>
    <p style="font-size:0.75rem;color:#718096;margin-top:2px;">Elige qué quieres reportar y, si quieres, filtra por una entidad. Descárgalo en PDF o Excel.</p>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:600px;">
    <form method="GET" action="{{ route('superadmin.reportes.descargar') }}">

        <div style="margin-bottom:1.1rem;">
            <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.4rem;">
                ¿Qué quieres reportar?
            </label>
            <select name="modulo" id="modulo" required
                style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.6rem 0.75rem;font-size:0.9rem;background:white;">
                <option value="general">Todos los módulos (reporte general)</option>
                @foreach($modulos as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom:1.25rem;">
            <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.4rem;">
                Entidad (opcional)
            </label>
            <select name="entidad_id" id="entidad_id"
                style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.6rem 0.75rem;font-size:0.9rem;background:white;">
                <option value="">-- Todas las entidades --</option>
                @foreach($entidades as $entidad)
                <option value="{{ $entidad['id'] }}">{{ $entidad['label'] }}</option>
                @endforeach
            </select>
            <p style="font-size:0.7rem;color:#94A3B8;margin-top:0.3rem;">
                Deja "Todas" para incluir todo el sistema, o elige una entidad para ver solo lo suyo
                (en cualquier módulo: Entidades, Usuarios, Plan, OPND, OEI, Proyectos, Metas o Indicadores).
            </p>
        </div>

        <div style="display:flex;gap:0.5rem;">
            <button type="submit" name="formato" value="pdf"
                style="background:white;color:#DC2626;border:1.5px solid #DC2626;font-size:0.85rem;font-weight:600;padding:0.6rem 1.2rem;border-radius:8px;cursor:pointer;">
                Descargar PDF
            </button>
            <button type="submit" name="formato" value="excel"
                style="background:white;color:#166534;border:1.5px solid #166534;font-size:0.85rem;font-weight:600;padding:0.6rem 1.2rem;border-radius:8px;cursor:pointer;">
                Descargar Excel
            </button>
        </div>
    </form>
</div>
@endsection
