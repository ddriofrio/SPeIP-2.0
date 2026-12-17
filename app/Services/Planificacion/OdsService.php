<?php

namespace App\Services\Planificacion;

use App\Models\Catalogo\OdsCatalogo;
use App\Models\Catalogo\OdsMetaCatalogo;
use App\Models\Ods;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OdsService
{
    public function crear(User $user, array $datos): Ods
    {
        return DB::transaction(function () use ($user, $datos) {
            $catalogo = $this->objetivoDisponible((int) $datos['ods_catalogo_id']);

            $od = Ods::create([
                'ods_catalogo_id' => $catalogo->id,
                'numero' => $catalogo->numero,
                'nombre' => $catalogo->nombre,
                'descripcion' => $datos['descripcion'] ?? null,
                'user_id' => $user->id,
                'estado' => true,
            ]);

            $this->sincronizarMetas($od, $catalogo, $datos['metas_seleccionadas']);

            return $od;
        });
    }

    public function actualizar(Ods $od, array $datos): Ods
    {
        return DB::transaction(function () use ($od, $datos) {
            $catalogo = $this->objetivoDisponible((int) $datos['ods_catalogo_id'], $od);

            $od->update([
                'ods_catalogo_id' => $catalogo->id,
                'numero' => $catalogo->numero,
                'nombre' => $catalogo->nombre,
                'descripcion' => $datos['descripcion'] ?? null,
            ]);

            $this->sincronizarMetas($od, $catalogo, $datos['metas_seleccionadas']);

            return $od;
        });
    }

    /** Reemplaza la relación pivote con las metas oficiales seleccionadas. */
    private function sincronizarMetas(Ods $od, OdsCatalogo $catalogo, array $metasIds): void
    {
        $metasPrevias = $od->metasSeleccionadas()
            ->pluck('ods_metas_catalogo.id')
            ->all();

        if (empty($metasIds)) {
            $od->metasSeleccionadas()->detach();

            return;
        }

        $metas = OdsMetaCatalogo::query()
            ->where('ods_catalogo_id', $catalogo->id)
            ->whereIn('id', array_unique($metasIds))
            ->where(function ($query) use ($metasPrevias) {
                $query->where('estado', true);

                if ($metasPrevias !== []) {
                    $query->orWhereIn('id', $metasPrevias);
                }
            })
            ->get();

        $selecciones = $metas->mapWithKeys(fn (OdsMetaCatalogo $meta) => [
            $meta->id => [
                'codigo' => $meta->codigo,
                'descripcion' => $meta->descripcion,
            ],
        ])->all();

        $od->metasSeleccionadas()->sync($selecciones);
    }

    private function objetivoDisponible(int $id, ?Ods $actual = null): OdsCatalogo
    {
        $consulta = OdsCatalogo::query()
            ->whereKey($id)
            ->where(function ($query) use ($actual) {
                $query->where(function ($activo) {
                    $activo->where('estado', true)
                        ->whereHas('agenda', fn ($agenda) => $agenda->where('estado', true));
                });

                if ($actual?->ods_catalogo_id) {
                    $query->orWhere('id', $actual->ods_catalogo_id);
                }
            });

        return $consulta->firstOrFail();
    }
}
