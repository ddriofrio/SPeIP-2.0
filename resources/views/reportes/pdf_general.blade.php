<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte general</title>
    <style>
        {!! file_get_contents(public_path('css/reportes-pdf.css')) !!}
    </style>
</head>
<body>
    <div class="portada">
        <h1>Reporte general — todos los módulos</h1>
        <p class="subtitulo">SPeIP 2.0</p>
        <p class="meta">Generado el {{ $generadoEl->format('d/m/Y H:i') }} — {{ count($secciones) }} módulo(s) incluidos</p>
    </div>

    @foreach ($secciones as $seccion)
        <div class="seccion">
            <h2>{{ $seccion['titulo'] }}</h2>
            <p class="conteo">{{ count($seccion['filas']) }} registro(s)</p>
            <table>
                <thead>
                    <tr>
                        @foreach ($seccion['columnas'] as $columna)
                            <th>{{ $columna }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse ($seccion['filas'] as $fila)
                        <tr>
                            @foreach ($fila as $celda)
                                <td>{{ $celda ?? '—' }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-cell" colspan="{{ count($seccion['columnas']) }}">
                                No se encontraron registros.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endforeach

    <p class="footer">Sistema de Planificación e Inversión Pública (SPeIP 2.0) — Reporte generado automáticamente</p>
</body>
</html>
