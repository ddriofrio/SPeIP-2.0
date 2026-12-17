<?php

namespace App\Http\Requests\Planificacion;

use App\Models\Opnd;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OpndRequest extends FormRequest
{
    public function authorize(): bool
    {
        $opnd = $this->route('opnd');

        $user = $this->user();

        return $user && ($opnd ? $user->can('update', $opnd) : $user->esOperativo());
    }

    public function rules(): array
    {
        $objetivos = Opnd::objetivosPorEje()[$this->input('eje')] ?? [];
        $objetivoSeleccionado = collect($objetivos)->firstWhere('nombre', $this->input('nombre'));
        $nombresObjetivos = array_column($objetivos, 'nombre');

        return [
            'plan_id' => [
                'required',
                Rule::exists('planes_institucionales', 'id')->where(fn ($query) => $query
                    ->where('user_id', $this->user()->id)
                    ->where('estado', true)
                    ->whereNull('deleted_at')),
            ],
            'eje' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! in_array($value, Opnd::ejes(), true)) {
                        $fail('Seleccione un eje oficial del Plan Nacional de Desarrollo.');
                    }
                },
            ],
            'numero' => [
                'required',
                'integer',
                function (string $attribute, mixed $value, \Closure $fail) use ($objetivoSeleccionado): void {
                    if (! $objetivoSeleccionado || (int) $value !== $objetivoSeleccionado['numero']) {
                        $fail('El número no corresponde al objetivo oficial seleccionado.');
                    }
                },
            ],
            'nombre' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail) use ($nombresObjetivos): void {
                    if (! in_array($value, $nombresObjetivos, true)) {
                        $fail('Seleccione un objetivo oficial correspondiente al eje indicado.');
                    }
                },
            ],
            'descripcion' => ['nullable', 'string'],
        ];
    }
}
