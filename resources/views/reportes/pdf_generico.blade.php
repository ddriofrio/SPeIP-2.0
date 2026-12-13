<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>{{ $titulo }}</title>
    <style>
        {!! file_get_contents(public_path('css/reportes-pdf.css')) !!}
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
                @foreach ($columnas as $columna)
                    <th>{{ $columna }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($filas as $fila)
                <tr>
                    @foreach ($fila as $celda)
                        <td>{{ $celda ?? '—' }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td class="empty-cell" colspan="{{ count($columnas) }}">
                        No se encontraron registros.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">Sistema de Planificación e Inversión Pública (SPeIP 2.0) — Reporte generado automáticamente</p>
</body>
</html>
