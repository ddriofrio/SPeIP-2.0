<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Reporte general: un libro de Excel con una hoja por módulo (Plan, ODS,
 * OPND, OEI, Proyectos, Metas, Indicadores). Cada hoja reutiliza
 * GenericReporteExport, la misma clase que ya usa el reporte de un solo
 * módulo.
 */
class ReporteGeneralExport implements WithMultipleSheets
{
    /**
     * @param  array<int, array{titulo: string, columnas: array, filas: array}>  $secciones
     */
    public function __construct(private readonly array $secciones) {}

    public function sheets(): array
    {
        return array_map(
            fn (array $seccion) => new GenericReporteExport($seccion['columnas'], $seccion['filas'], $seccion['titulo']),
            $this->secciones
        );
    }
}
