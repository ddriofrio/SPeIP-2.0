<?php

namespace Database\Seeders;

use App\Models\Catalogo\OdsMetaCatalogo;
use App\Models\Entidad;
use App\Models\Ods;
use App\Models\User;
use Illuminate\Database\Seeder;

class OdsMetasSeeder extends Seeder
{
    /** Metas oficiales elegidas como ejemplo para los ODS de cada entidad. */
    private const SELECCIONES = [
        '1760000900001' => [
            8 => ['8.3', '8.10'],
            17 => ['17.1'],
        ],
        '1760001120001' => [
            3 => ['3.8'],
            2 => ['2.2'],
        ],
        '1760001040001' => [
            4 => ['4.1'],
            5 => ['5.1'],
        ],
        '1768150940001' => [
            8 => ['8.5', '8.6'],
        ],
    ];

    public function run(): void
    {
        foreach (self::SELECCIONES as $ruc => $odsPorNumero) {
            $entidad = Entidad::where('ruc', $ruc)->first();

            if (! $entidad) {
                $this->command?->warn("Entidad con RUC {$ruc} no encontrada. Corre EntidadesPublicasSeeder primero.");

                continue;
            }

            $usuarioOperativo = User::where('entidad_id', $entidad->id)
                ->whereHas('rol', fn ($query) => $query->where('nombre_rol', 'operativo'))
                ->first();

            if (! $usuarioOperativo) {
                $this->command?->warn("La entidad \"{$entidad->razon_social}\" no tiene usuario operativo.");

                continue;
            }

            $registrosOds = Ods::where('user_id', $usuarioOperativo->id)->get();

            foreach ($registrosOds as $ods) {
                $metasDisponibles = OdsMetaCatalogo::query()
                    ->where('ods_catalogo_id', $ods->ods_catalogo_id)
                    ->where('estado', true)
                    ->get()
                    ->keyBy('codigo');

                $codigosMetas = $odsPorNumero[$ods->numero] ?? [];
                $selecciones = [];

                foreach ($codigosMetas as $codigo) {
                    $metaCatalogo = $metasDisponibles->get($codigo);

                    if (! $metaCatalogo) {
                        continue;
                    }

                    $selecciones[$metaCatalogo->id] = [
                        'codigo' => $metaCatalogo->codigo,
                        'descripcion' => $metaCatalogo->descripcion,
                    ];
                }

                // Respaldo para datos demostrativos; no representa una alineación institucional validada.
                if ($selecciones === [] && $metasDisponibles->isNotEmpty()) {
                    $metaCatalogo = $metasDisponibles->first();
                    $selecciones[$metaCatalogo->id] = [
                        'codigo' => $metaCatalogo->codigo,
                        'descripcion' => $metaCatalogo->descripcion,
                    ];
                }

                if ($selecciones === []) {
                    $this->command?->warn("El ODS {$ods->numero} de {$entidad->razon_social} no tiene metas activas en su catálogo.");

                    continue;
                }

                $ods->metasSeleccionadas()->sync($selecciones);
            }
        }
    }
}
