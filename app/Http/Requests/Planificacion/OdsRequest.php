<?php

namespace App\Http\Requests\Planificacion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OdsRequest extends FormRequest
{
    public function authorize(): bool
    {
        $od = $this->route('od');

        $user = $this->user();

        return $user && ($od ? $user->can('update', $od) : $user->esOperativo());
    }

    public function rules(): array
    {
        $od = $this->route('od');
        $odsCatalogoActual = $od?->ods_catalogo_id;
        $metasActuales = $od?->metasSeleccionadas()
            ->pluck('ods_metas_catalogo.id')
            ->all() ?? [];

        return [
            'ods_catalogo_id' => [
                'required',
                'integer',
                Rule::exists('ods_catalogo', 'id')->where(function ($query) use ($odsCatalogoActual) {
                    $query->where(function ($disponible) {
                        $disponible->where('estado', true)
                            ->whereExists(function ($agenda) {
                                $agenda->selectRaw('1')
                                    ->from('ods_agendas')
                                    ->whereColumn('ods_agendas.id', 'ods_catalogo.agenda_id')
                                    ->where('ods_agendas.estado', true);
                            });
                    });

                    if ($odsCatalogoActual) {
                        $query->orWhere('id', $odsCatalogoActual);
                    }
                }),
            ],
            'metas_seleccionadas' => ['required', 'array', 'min:1'],
            'metas_seleccionadas.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('ods_metas_catalogo', 'id')
                    ->where('ods_catalogo_id', (int) $this->input('ods_catalogo_id'))
                    ->where(function ($query) use ($metasActuales) {
                        $query->where('estado', true);

                        if ($metasActuales !== []) {
                            $query->orWhereIn('id', $metasActuales);
                        }
                    }),
            ],
            'descripcion' => ['nullable', 'string'],
        ];
    }
}
