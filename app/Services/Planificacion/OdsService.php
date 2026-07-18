<?php

namespace App\Services\Planificacion;

use App\Models\Ods;
use App\Models\User;

class OdsService
{
    public function crear(User $user, array $datos): Ods
    {
        $od = Ods::create([
            'numero' => $datos['numero'],
            'descripcion' => $datos['descripcion'] ?? null,
            'nombre' => $this->nombreDelCatalogo($datos['numero']),
            'user_id' => $user->id,
            'estado' => true,
        ]);

        $this->sincronizarMetas($od, $datos['metas_seleccionadas'] ?? []);

        return $od;
    }

    public function actualizar(Ods $od, array $datos): Ods
    {
        $od->update([
            'numero' => $datos['numero'],
            'descripcion' => $datos['descripcion'] ?? null,
            'nombre' => $this->nombreDelCatalogo($datos['numero']),
        ]);

        $this->sincronizarMetas($od, $datos['metas_seleccionadas'] ?? []);

        return $od;
    }

    /** Reemplaza las metas seleccionadas del ODS por la lista de códigos recibida. */
    private function sincronizarMetas(Ods $od, array $codigos): void
    {
        $od->metasSeleccionadas()->delete();

        if (empty($codigos)) {
            return;
        }

        $catalogoMetas = Ods::metas($od->numero);

        $od->metasSeleccionadas()->createMany(
            collect($codigos)
                ->unique()
                ->map(fn ($codigo) => [
                    'codigo' => $codigo,
                    'descripcion' => $catalogoMetas[$codigo] ?? null,
                ])
                ->all()
        );
    }

    private function nombreDelCatalogo(int $numero): string
    {
        return Ods::catalogo()[$numero] ?? '';
    }
}
