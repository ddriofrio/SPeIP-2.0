<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>{{ $titulo }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; color: #1F2933; font-size: 11px; }
        .header { border-bottom: 2px solid #1A3A5C; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { color: #1A3A5C; font-size: 16px; margin: 0 0 4px 0; }
        .header .subtitulo { color: #C8922A; font-size: 11px; font-weight: bold; margin: 0; }
        .meta { color: #718096; font-size: 9px; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        thead th {
            background: #1A3A5C; color: #FFFFFF; font-size: 10px; text-align: left;
            padding: 6px 8px; border: 1px solid #1A3A5C;
        }
        tbody td { padding: 6px 8px; border: 1px solid #E2E8F0; font-size: 10px; vertical-align: top; }
        tbody tr:nth-child(even) { background: #F8FAFC; }
        .footer { margin-top: 18px; color: #A0AEC0; font-size: 8px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte de {{ $titulo }}</h1>
        <p class="subtitulo">SPeIP 2.0</p>
        <p class="meta">
            Generado el {{ $generadoEl->format('d/m/Y H:i') }} — {{ count($filas) }} registro(s) en este reporte
        </p>
    </div>

    <table>
        <thead>
            <tr>
                @foreach($columnas as $columna)
                <th>{{ $columna }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($filas as $fila)
            <tr>
                @foreach($fila as $celda)
                <td>{{ $celda ?? '—' }}</td>
                @endforeach
            </tr>
            @empty
            <tr>
                <td colspan="{{ count($columnas) }}" style="text-align:center;color:#718096;">No se encontraron registros.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">Sistema de Planificación e Inversión Pública (SPeIP 2.0) — Reporte generado automáticamente</p>
</body>
</html>
