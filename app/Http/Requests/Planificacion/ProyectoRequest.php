<?php

namespace App\Http\Requests\Planificacion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProyectoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $proyecto = $this->route('proyecto');

        $user = $this->user();

        return $user && ($proyecto ? $user->can('update', $proyecto) : $user->esOperativo());
    }

    public function rules(): array
    {
        return [
            'oei_id' => [
                'required',
                Rule::exists('oeis', 'id')->where(fn ($query) => $query
                    ->where('user_id', $this->user()->id)
                    ->where('estado', true)),
            ],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string'],
            'tipo_proyecto' => ['required', 'in:PIP,PDS,PMI,APP'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['required', 'date', 'after:fecha_inicio'],
            'monto_total' => ['required', 'numeric', 'min:0'],
        ];
    }
}
