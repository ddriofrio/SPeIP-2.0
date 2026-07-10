@extends('layouts.app-simple')
@section('title', 'Nuevo ODS')

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.ods.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">Nuevo Objetivo de Desarrollo Sostenible</h2>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:640px;">
    <form method="POST" action="{{ route('planificacion.ods.store') }}">
        @csrf
        <div style="display:flex;flex-direction:column;gap:1rem;">

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Número de ODS</label>
                <select name="numero" id="selector_numero" onchange="cargarNombre()"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="">-- Seleccione un ODS --</option>
                    @foreach($catalogo as $numero => $nombre)
                        <option value="{{ $numero }}" {{ old('numero') == $numero ? 'selected' : '' }}>
                            ODS {{ $numero }}: {{ $nombre }}
                        </option>
                    @endforeach
                </select>
                @error('numero')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Nombre del ODS</label>
                <input type="text" id="campo_nombre" value="{{ old('nombre') }}" readonly
                    style="width:100%;border:1.5px solid #e2e8f0;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;background:#F8FAFC;box-sizing:border-box;color:#64748B;">
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Meta del ODS (opcional)</label>
                <select name="meta_codigo" id="selector_meta" onchange="cargarMeta()"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="">-- Seleccione una meta --</option>
                </select>
                @error('meta_codigo')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Descripción de la meta</label>
                <textarea id="campo_meta_descripcion" rows="3" readonly
                    style="width:100%;border:1.5px solid #e2e8f0;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;background:#F8FAFC;box-sizing:border-box;color:#64748B;"></textarea>
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Descripción adaptada a tu entidad (opcional)</label>
                <textarea name="descripcion" rows="3"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">{{ old('descripcion') }}</textarea>
            </div>

        </div>

        <div style="margin-top:1.5rem;display:flex;gap:0.75rem;">
            <button type="submit"
                style="background:#1A3A5C;color:white;font-weight:700;font-size:0.875rem;padding:0.6rem 1.5rem;border:none;border-radius:10px;cursor:pointer;">
                Guardar ODS
            </button>
            <a href="{{ route('planificacion.ods.index') }}"
               style="font-size:0.875rem;color:#64748B;padding:0.6rem 1rem;border:1px solid #d1d5db;border-radius:10px;text-decoration:none;">
                Cancelar
            </a>
        </div>
    </form>
</div>

<div id="catalogo-data" data-catalogo='@json($catalogo)' data-metas='@json($metasOds)'
     data-meta-seleccionada="{{ old('meta_codigo') }}" style="display:none;"></div>

<script>
    const el = document.getElementById('catalogo-data');
    const catalogo = JSON.parse(el.dataset.catalogo);
    const metasOds = JSON.parse(el.dataset.metas);
    const metaSeleccionada = el.dataset.metaSeleccionada;

    function cargarNombre() {
        const numero = document.getElementById('selector_numero').value;
        document.getElementById('campo_nombre').value = catalogo[numero] ?? '';
        cargarSelectorMetas();
    }

    function cargarSelectorMetas() {
        const numero = document.getElementById('selector_numero').value;
        const metas = metasOds[numero] ?? {};
        const selector = document.getElementById('selector_meta');

        selector.innerHTML = '<option value="">-- Seleccione una meta --</option>';
        for (const codigo in metas) {
            const option = document.createElement('option');
            option.value = codigo;
            option.textContent = codigo + ' — ' + metas[codigo];
            if (codigo === metaSeleccionada) option.selected = true;
            selector.appendChild(option);
        }
        cargarMeta();
    }

    function cargarMeta() {
        const numero = document.getElementById('selector_numero').value;
        const codigo = document.getElementById('selector_meta').value;
        const metas = metasOds[numero] ?? {};
        document.getElementById('campo_meta_descripcion').value = metas[codigo] ?? '';
    }

    document.addEventListener('DOMContentLoaded', function () {
        cargarNombre();
    });
</script>
@endsection