<?php

namespace App\Http\Requests\Planificacion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlanInstitucionalRequest extends FormRequest
{
    public function authorize(): bool
    {
        $plan = $this->route('plan');

        $user = $this->user();

        return $user && ($plan ? $user->can('update', $plan) : $user->esOperativo());
    }

    public function rules(): array
    {
        $plan = $this->route('plan');
        $odsSeleccionadosActuales = $plan?->ods()
            ->withTrashed()
            ->pluck('ods_entidad.id')
            ->all() ?? [];
        $usuarioId = (int) $this->user()->id;

        return [
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'mision' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'anio_inicio' => ['bail', 'required', 'integer', 'min:2000', 'max:2155'],
            'anio_fin' => ['bail', 'required', 'integer', 'min:2000', 'max:2155', 'gte:anio_inicio'],
            'ods_seleccionados' => ['nullable', 'array'],
            'ods_seleccionados.*' => [
                'integer',
                Rule::exists('ods_entidad', 'id')->where(function ($query) use ($usuarioId, $odsSeleccionadosActuales) {
                    $query->where(function ($vigente) use ($usuarioId) {
                        $vigente
                            ->where('ods_entidad.user_id', $usuarioId)
                            ->where('ods_entidad.estado', true)
                            ->whereNull('ods_entidad.deleted_at')
                            ->whereExists(function ($catalogo) {
                                $catalogo->selectRaw('1')
                                    ->from('ods_catalogo')
                                    ->join('ods_agendas', 'ods_agendas.id', '=', 'ods_catalogo.agenda_id')
                                    ->whereColumn('ods_catalogo.id', 'ods_entidad.ods_catalogo_id')
                                    ->where('ods_catalogo.estado', true)
                                    ->where('ods_agendas.estado', true);
                            });
                    });

                    if ($odsSeleccionadosActuales !== []) {
                        $query->orWhereIn('ods_entidad.id', $odsSeleccionadosActuales);
                    }
                }),
            ],
        ];
    }
}
