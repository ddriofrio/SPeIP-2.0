<?php

namespace App\Http\Requests\Planificacion;

use Illuminate\Foundation\Http\FormRequest;

class OpndRequest extends FormRequest
{
    public function authorize(): bool
    {
        $opnd = $this->route('opnd');

        return $opnd ? $this->user()->can('update', $opnd) : true;
    }

    public function rules(): array
    {
        return [
            'plan_id' => ['required', 'exists:planes_institucionales,id'],
            'eje' => ['required', 'string'],
            'numero' => ['required', 'integer'],
            'nombre' => ['required', 'string'],
            'descripcion' => ['nullable', 'string'],
        ];
    }
}
