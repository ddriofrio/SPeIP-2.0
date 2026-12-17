<?php

namespace Database\Seeders;

use App\Models\Catalogo\AgendaOds;
use App\Models\Catalogo\OdsCatalogo;
use App\Models\Catalogo\OdsMetaCatalogo;
use App\Models\Ods;
use App\Support\Catalogos\MetasOds;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogoOdsSeeder extends Seeder
{
    private const OBJETIVOS = [
        1 => 'Fin de la Pobreza',
        2 => 'Hambre Cero',
        3 => 'Salud y Bienestar',
        4 => 'Educación de Calidad',
        5 => 'Igualdad de Género',
        6 => 'Agua Limpia y Saneamiento',
        7 => 'Energía Asequible y No Contaminante',
        8 => 'Trabajo Decente y Crecimiento Económico',
        9 => 'Industria, Innovación e Infraestructura',
        10 => 'Reducción de las Desigualdades',
        11 => 'Ciudades y Comunidades Sostenibles',
        12 => 'Producción y Consumo Responsables',
        13 => 'Acción por el Clima',
        14 => 'Vida Submarina',
        15 => 'Vida de Ecosistemas Terrestres',
        16 => 'Paz, Justicia e Instituciones Sólidas',
        17 => 'Alianzas para Lograr los Objetivos',
    ];

    public function run(): void
    {
        $agenda = AgendaOds::firstOrCreate(
            ['nombre' => 'Agenda 2030'],
            [
                'anio_inicio' => 2015,
                'anio_fin' => 2030,
                'descripcion' => 'Agenda de Desarrollo Sostenible de las Naciones Unidas.',
                'estado' => true,
            ]
        );

        foreach (self::OBJETIVOS as $numero => $nombre) {
            $objetivo = OdsCatalogo::firstOrCreate(
                ['agenda_id' => $agenda->id, 'numero' => $numero],
                [
                    'nombre' => $nombre,
                    'descripcion' => "Objetivo de Desarrollo Sostenible #{$numero}: {$nombre}.",
                    'estado' => true,
                ]
            );

            foreach (MetasOds::de($numero) as $codigo => $descripcion) {
                OdsMetaCatalogo::firstOrCreate(
                    ['ods_catalogo_id' => $objetivo->id, 'codigo' => $codigo],
                    ['descripcion' => $descripcion, 'estado' => true]
                );
            }
        }

        $objetivosPorNumero = OdsCatalogo::query()
            ->where('agenda_id', $agenda->id)
            ->get()
            ->keyBy('numero');

        Ods::withTrashed()->whereNull('ods_catalogo_id')->get()->each(function (Ods $registro) use ($objetivosPorNumero) {
            $objetivo = $objetivosPorNumero->get($registro->numero);

            if (! $objetivo) {
                return;
            }

            $registro->forceFill([
                'ods_catalogo_id' => $objetivo->id,
                'nombre' => $objetivo->nombre,
            ])->save();
        });

        DB::table('ods_meta')->whereNull('meta_catalogo_id')->get()->each(function ($seleccion) {
            $odsCatalogoId = Ods::withTrashed()->find($seleccion->ods_id)?->ods_catalogo_id;

            if (! $odsCatalogoId) {
                return;
            }

            $meta = OdsMetaCatalogo::query()
                ->where('ods_catalogo_id', $odsCatalogoId)
                ->where('codigo', $seleccion->codigo)
                ->first();

            if ($meta) {
                DB::table('ods_meta')->where('id', $seleccion->id)->update([
                    'meta_catalogo_id' => $meta->id,
                    'descripcion' => $meta->descripcion,
                ]);
            }
        });
    }
}
