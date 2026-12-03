<?php

namespace App\Http\Requests\Planificacion;

use App\Enums\TipoModuloSeguimiento;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SeguimientoPlanificacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esOperativo() ?? false;
    }

    public function rules(): array
    {
        $proyectoId = $this->input('proyecto_id');
        $metaId = $this->input('meta_id');

        return [
            'tipo_modulo' => ['required', Rule::enum(TipoModuloSeguimiento::class)],
            'proyecto_id' => [
                'required',
                'integer',
                Rule::exists('proyectos', 'id')->where('user_id', $this->user()->id),
            ],
            'meta_id' => [
                'nullable',
                'integer',
                'required_if:tipo_modulo,meta,indicador',
                'prohibited_if:tipo_modulo,proyecto',
                Rule::exists('metas', 'id')->where('proyecto_id', $proyectoId),
            ],
            'indicador_id' => [
                'nullable',
                'integer',
                'required_if:tipo_modulo,indicador',
                'prohibited_unless:tipo_modulo,indicador',
                Rule::exists('indicadores', 'id')->where('meta_id', $metaId),
            ],
            'avance_fisico' => ['required', 'numeric', 'min:0', 'max:100'],
            'fecha_seguimiento' => ['required', 'date', 'before_or_equal:today'],
            'observaciones' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
