<?php

namespace App\Http\Requests\Planificacion;

use App\Enums\EstadoSeguimiento;
use App\Enums\TipoModuloSeguimiento;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SeguimientoPlanificacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $seguimiento = $this->route('seguimiento');
        $user = $this->user();

        return $user && ($seguimiento
            ? $user->can('update', $seguimiento)
            : $user->esRevisorInstitucional());
    }

    public function rules(): array
    {
        $proyectoId = $this->input('proyecto_id');
        $metaId = $this->input('meta_id');
        $seguimientoActual = $this->route('seguimiento');
        $imagenesExistentes = count($seguimientoActual?->imagenes ?? []);
        $imagenesRestantes = max(0, 5 - $imagenesExistentes);

        return [
            'tipo_modulo' => ['required', Rule::enum(TipoModuloSeguimiento::class)],
            'proyecto_id' => [
                'required',
                'integer',
                Rule::exists('proyectos', 'id'),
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
            'estado_informe' => ['nullable', Rule::enum(EstadoSeguimiento::class)],
            'fecha_seguimiento' => ['required', 'date', 'before_or_equal:today'],
            'observaciones' => ['nullable', 'string', 'max:5000'],
            'imagenes' => ['nullable', 'array', 'max:'.$imagenesRestantes],
            'imagenes.*' => ['image', 'mimes:jpeg,png,webp', 'max:5120'],
        ];
    }
}
