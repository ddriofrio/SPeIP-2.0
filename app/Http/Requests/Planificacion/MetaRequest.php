<?php

namespace App\Http\Requests\Planificacion;

use Illuminate\Foundation\Http\FormRequest;

class MetaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $meta = $this->route('meta');

        return $meta ? $this->user()->can('update', $meta) : true;
    }

    public function rules(): array
    {
        $rules = [
            'nombre_meta' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'linea_base' => ['required', 'numeric'],
            'valor_actual' => ['required', 'numeric'],
            'valor_esperado' => ['required', 'numeric'],
        ];

        // El proyecto solo se define al crear la meta; no se reasigna después.
        // El OEI se deriva del proyecto (ver MetaService), no se pide en el formulario.
        if (! $this->route('meta')) {
            $rules['proyecto_id'] = ['required', 'exists:proyectos,id'];
        }

        return $rules;
    }
}
