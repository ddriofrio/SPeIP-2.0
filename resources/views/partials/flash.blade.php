@if(session('success'))
    <div style="background:#F0FDF4;border:1px solid #86EFAC;color:#166534;padding:0.75rem 1rem;border-radius:8px;font-size:0.85rem;margin-bottom:1rem;display:flex;align-items:center;gap:0.5rem;">
        <span>✓</span>
        <p style="margin:0;">{{ session('success') }}</p>
    </div>
@endif

@if(session('error'))
    <div style="background:#FEF2F2;border:1px solid #FCA5A5;color:#991B1B;padding:0.75rem 1rem;border-radius:8px;font-size:0.85rem;margin-bottom:1rem;display:flex;align-items:center;gap:0.5rem;">
        <span>!</span>
        <p style="margin:0;">{{ session('error') }}</p>
    </div>
@endif