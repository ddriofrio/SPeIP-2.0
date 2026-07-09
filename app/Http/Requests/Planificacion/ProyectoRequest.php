<?php

namespace App\Http\Requests\Planificacion;

use Illuminate\Foundation\Http\FormRequest;

class ProyectoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $proyecto = $this->route('proyecto');

        return $proyecto ? $this->user()->can('update', $proyecto) : true;
    }

    public function rules(): array
    {
        return [
            'oei_id' => ['required', 'exists:oeis,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string'],
            'tipo_proyecto' => ['required', 'in:PIP,PDS,PMI,APP'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['required', 'date', 'after:fecha_inicio'],
            'monto_total' => ['required', 'numeric', 'min:0'],
        ];
    }
}
