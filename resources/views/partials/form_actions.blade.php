<div style="margin-top:1.5rem;padding-top:1rem;border-top:1px solid #E2E8F0;display:flex;gap:0.75rem;flex-wrap:wrap;">
    <button type="submit"
        style="background:#1A3A5C;color:white;font-weight:700;font-size:0.875rem;padding:0.6rem 1.5rem;border:none;border-radius:10px;cursor:pointer;transition:background 0.15s;">
        {{ $submitLabel ?? 'Guardar' }}
    </button>
    <a href="{{ $cancelUrl }}"
       style="font-size:0.875rem;color:#64748B;padding:0.6rem 1rem;border:1px solid #d1d5db;border-radius:10px;text-decoration:none;display:inline-block;">
        {{ $cancelLabel ?? 'Cancelar' }}
    </a>
</div>