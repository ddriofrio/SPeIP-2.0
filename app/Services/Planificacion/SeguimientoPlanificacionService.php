<?php

namespace App\Services\Planificacion;

use App\Enums\EstadoSeguimiento;
use App\Enums\TipoModuloSeguimiento;
use App\Models\Indicador;
use App\Models\Meta;
use App\Models\Proyecto;
use App\Models\SeguimientoPlanificacion;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class SeguimientoPlanificacionService
{
    public function registrar(User $usuario, array $datos): SeguimientoPlanificacion
    {
        return $this->guardar($usuario, $datos, new SeguimientoPlanificacion);
    }

    public function actualizar(User $usuario, SeguimientoPlanificacion $seguimiento, array $datos): SeguimientoPlanificacion
    {
        return $this->guardar($usuario, $datos, $seguimiento);
    }

    private function guardar(User $usuario, array $datos, SeguimientoPlanificacion $seguimiento): SeguimientoPlanificacion
    {
        return DB::transaction(function () use ($usuario, $datos, $seguimiento) {
            abort_if($usuario->entidad_id === null, 403);

            $proyecto = Proyecto::query()
                ->whereHas('oei.opnd.plan', fn ($query) => $query->where('entidad_id', $usuario->entidad_id))
                ->findOrFail($datos['proyecto_id']);

            $tipoModulo = TipoModuloSeguimiento::from($datos['tipo_modulo']);
            $meta = null;
            $indicador = null;

            if (in_array($tipoModulo, [TipoModuloSeguimiento::Meta, TipoModuloSeguimiento::Indicador], true)) {
                $meta = Meta::query()
                    ->where('proyecto_id', $proyecto->id)
                    ->findOrFail($datos['meta_id']);
            }

            if ($tipoModulo === TipoModuloSeguimiento::Indicador) {
                $indicador = Indicador::query()
                    ->where('meta_id', $meta->id)
                    ->findOrFail($datos['indicador_id']);
            }

            $seguimiento->fill([
                'tipo_modulo' => $tipoModulo,
                'proyecto_id' => $proyecto->id,
                'meta_id' => $meta?->id,
                'indicador_id' => $indicador?->id,
                'user_id' => $seguimiento->exists ? $seguimiento->user_id : $usuario->id,
                'avance_fisico' => $datos['avance_fisico'],
                'estado_informe' => $datos['estado_informe'] ?? $seguimiento->estado_informe ?? EstadoSeguimiento::SinRevisar,
                'fecha_seguimiento' => $datos['fecha_seguimiento'],
                'observaciones' => $datos['observaciones'] ?? null,
            ]);
            $seguimiento->save();

            $imagenes = $seguimiento->imagenes ?? [];
            $imagenesNuevas = $datos['imagenes'] ?? [];

            abort_if(
                count($imagenes) + count($imagenesNuevas) > 5,
                422,
                'Un seguimiento puede conservar hasta cinco imágenes de evidencia.',
            );

            foreach ($imagenesNuevas as $imagen) {
                if ($imagen instanceof UploadedFile) {
                    $imagenes[] = $imagen->store("seguimientos/{$usuario->entidad_id}", 'local');
                }
            }

            if ($imagenes !== ($seguimiento->imagenes ?? [])) {
                $seguimiento->forceFill(['imagenes' => $imagenes])->save();
            }

            return $seguimiento->refresh();
        });
    }
}
