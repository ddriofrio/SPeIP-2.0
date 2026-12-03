@if(isset($entidades) && $entidades->isNotEmpty())
    <div style="margin:0 0 1rem;max-width:360px;">
        <label for="entidad_id" style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
            Filtrar por entidad
        </label>
        <select id="entidad_id" name="entidad_id" onchange="this.form.submit()"
            style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.5rem 0.75rem;font-size:0.85rem;background:white;">
            <option value="">Todas las entidades</option>
            @foreach($entidades as $entidad)
                <option value="{{ $entidad->id }}" {{ request('entidad_id') == $entidad->id ? 'selected' : '' }}>
                    {{ $entidad->razon_social }}
                </option>
            @endforeach
        </select>
    </div>
@endif
