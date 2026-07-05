@extends('layouts.app-simple')
@section('title', 'Nuevo Objetivo OPND')

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.opnd.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">Nuevo Objetivo del Plan Nacional</h2>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:640px;">
    <form method="POST" action="{{ route('planificacion.opnd.store') }}">
        @csrf

        {{-- Input hidden para numero --}}
        <input type="hidden" name="numero" id="numero_hidden">

        <div style="display:flex;flex-direction:column;gap:1rem;">

            {{-- Plan --}}
            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Plan institucional</label>
                <select name="plan_id"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="">-- Seleccione un plan --</option>
                    @foreach($planes as $plan)
                        <option value="{{ $plan->id }}" {{ old('plan_id') == $plan->id ? 'selected' : '' }}>
                            {{ $plan->nombre }} ({{ $plan->anio_inicio }}-{{ $plan->anio_fin }})
                        </option>
                    @endforeach
                </select>
                @error('plan_id')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            {{-- Eje --}}
            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Eje estratégico</label>
                <select name="eje" id="selector_eje" onchange="cargarObjetivos()"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="">-- Seleccione un eje --</option>
                    @foreach($ejes as $eje)
                        <option value="{{ $eje }}" {{ old('eje') === $eje ? 'selected' : '' }}>{{ $eje }}</option>
                    @endforeach
                </select>
                @error('eje')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            {{-- Nombre del objetivo --}}
            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Objetivo del Plan Nacional</label>
                <select name="nombre" id="selector_nombre" onchange="actualizarNumero()"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="">-- Primero seleccione un eje --</option>
                </select>
                @error('nombre')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            {{-- Descripción --}}
            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Descripción adaptada a tu entidad (opcional)</label>
                <textarea name="descripcion" rows="3"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">{{ old('descripcion') }}</textarea>
            </div>

        </div>

        <div style="margin-top:1.5rem;display:flex;gap:0.75rem;">
            <button type="submit"
                style="background:#1A3A5C;color:white;font-weight:700;font-size:0.875rem;padding:0.6rem 1.5rem;border:none;border-radius:10px;cursor:pointer;">
                Guardar objetivo
            </button>
            <a href="{{ route('planificacion.opnd.index') }}"
               style="font-size:0.875rem;color:#64748B;padding:0.6rem 1rem;border:1px solid #d1d5db;border-radius:10px;text-decoration:none;">
                Cancelar
            </a>
        </div>
    </form>
</div>

<script>
function cargarObjetivos() {
    const eje = document.getElementById('selector_eje').value;
    const select = document.getElementById('selector_nombre');
    document.getElementById('numero_hidden').value = '';
    select.innerHTML = '<option value="">Cargando...</option>';

    if (!eje) {
        select.innerHTML = '<option value="">-- Primero seleccione un eje --</option>';
        return;
    }

    fetch(`/planificacion/opnd/por-eje/${encodeURIComponent(eje)}`)
        .then(r => r.json())
        .then(data => {
            select.innerHTML = '<option value="">-- Seleccione un objetivo --</option>';
            data.forEach(obj => {
                const option = document.createElement('option');
                option.value = obj.nombre;
                option.dataset.numero = obj.numero;
                option.textContent = `Objetivo ${obj.numero}: ${obj.nombre}`;
                select.appendChild(option);
            });
        });
}

function actualizarNumero() {
    const select = document.getElementById('selector_nombre');
    const selected = select.options[select.selectedIndex];
    document.getElementById('numero_hidden').value = selected.dataset.numero ?? '';
}
</script>
@endsection