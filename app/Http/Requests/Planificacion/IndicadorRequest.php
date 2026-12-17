<?php

namespace App\Http\Requests\Planificacion;

use App\Models\Indicador;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndicadorRequest extends FormRequest
{
    public function authorize(): bool
    {
        $indicador = $this->route('indicador');

        $user = $this->user();

        return $user && ($indicador ? $user->can('update', $indicador) : $user->esOperativo());
    }

    public function rules(): array
    {
        $rules = [
            'nombre_indicador' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'tipo_indicador' => ['required', Rule::in(array_keys(Indicador::tipos()))],
            'unidad_medida' => ['required', 'string', 'max:100'],
        ];

        // La meta solo se define al crear el indicador; es una relación 1 a 1
        // que no se reasigna después.
        if (! $this->route('indicador')) {
            $userId = (int) $this->user()->id;

            $rules['meta_id'] = [
                'required',
                Rule::exists('metas', 'id')->where(function ($query) use ($userId) {
                    $query->whereExists(function ($proyectos) use ($userId) {
                        $proyectos->selectRaw('1')
                            ->from('proyectos')
                            ->whereColumn('proyectos.id', 'metas.proyecto_id')
                            ->where('proyectos.user_id', $userId)
                            ->where('proyectos.estado', true)
                            ->whereNull('proyectos.deleted_at');
                    });
                }),
                Rule::unique('indicadores', 'meta_id'),
            ];
        }

        return $rules;
    }
}
