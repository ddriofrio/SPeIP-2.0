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

        return $indicador ? $this->user()->can('update', $indicador) : true;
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
            $rules['meta_id'] = ['required', 'exists:metas,id', 'unique:indicadores,meta_id'];
        }

        return $rules;
    }
}
