<?php

namespace App\Http\Requests\Planificacion;

use Illuminate\Foundation\Http\FormRequest;

class PlanInstitucionalRequest extends FormRequest
{
    public function authorize(): bool
    {
        $plan = $this->route('plan');

        return $plan ? $this->user()->can('update', $plan) : true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'mision' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'anio_inicio' => ['required', 'integer', 'min:2000'],
            'anio_fin' => ['required', 'integer', 'min:2000'],
            'ods_seleccionados' => ['nullable', 'array'],
            'ods_seleccionados.*' => ['integer', 'exists:ods_entidad,id'],
        ];
    }
}
