<?php

namespace App\Services\Planificacion;

use App\Models\Catalogo\AgendaOds;
use App\Models\Catalogo\OdsCatalogo;
use App\Models\Catalogo\OdsMetaCatalogo;
use Illuminate\Support\Facades\DB;

class CatalogoOdsService
{
    public function crearAgenda(array $datos): AgendaOds
    {
        return DB::transaction(function () use ($datos) {
            AgendaOds::query()->where('estado', true)->lockForUpdate()->get();
            AgendaOds::query()->where('estado', true)->update(['estado' => false]);

            return AgendaOds::create([...$datos, 'estado' => true]);
        });
    }

    public function actualizarAgenda(AgendaOds $agenda, array $datos): AgendaOds
    {
        unset($datos['estado']);
        $agenda->update($datos);

        return $agenda;
    }

    public function inhabilitarAgenda(AgendaOds $agenda): void
    {
        $agenda->update(['estado' => false]);
    }

    public function activarAgenda(AgendaOds $agenda): void
    {
        DB::transaction(function () use ($agenda) {
            AgendaOds::query()->where('estado', true)->lockForUpdate()->get();
            AgendaOds::query()
                ->where('estado', true)
                ->whereKeyNot($agenda->id)
                ->update(['estado' => false]);

            $agenda->update(['estado' => true]);
        });
    }

    public function crearObjetivo(AgendaOds $agenda, array $datos): OdsCatalogo
    {
        return $agenda->objetivos()->create($datos);
    }

    public function actualizarObjetivo(OdsCatalogo $objetivo, array $datos): OdsCatalogo
    {
        return DB::transaction(function () use ($objetivo, $datos) {
            $objetivo->update($datos);

            // Mantiene compatibles los registros institucionales existentes.
            $objetivo->registrosInstitucionales()->withTrashed()->update([
                'numero' => $objetivo->numero,
                'nombre' => $objetivo->nombre,
            ]);

            return $objetivo;
        });
    }

    public function inhabilitarObjetivo(OdsCatalogo $objetivo): void
    {
        $objetivo->update(['estado' => false]);
    }

    public function crearMeta(OdsCatalogo $objetivo, array $datos): OdsMetaCatalogo
    {
        return $objetivo->metas()->create($datos);
    }

    public function actualizarMeta(OdsMetaCatalogo $meta, array $datos): OdsMetaCatalogo
    {
        $meta->update($datos);

        return $meta;
    }

    public function inhabilitarMeta(OdsMetaCatalogo $meta): void
    {
        $meta->update(['estado' => false]);
    }
}
