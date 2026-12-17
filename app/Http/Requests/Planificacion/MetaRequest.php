<?php

namespace App\Http\Requests\Planificacion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MetaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $meta = $this->route('meta');

        $user = $this->user();

        return $user && ($meta ? $user->can('update', $meta) : $user->esOperativo());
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
            $rules['proyecto_id'] = [
                'required',
                Rule::exists('proyectos', 'id')->where(fn ($query) => $query
                    ->where('user_id', $this->user()->id)
                    ->where('estado', true)
                    ->whereNull('deleted_at')),
            ];
        }

        return $rules;
    }
}
