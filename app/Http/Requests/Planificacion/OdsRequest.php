<?php

namespace App\Http\Requests\Planificacion;

use Illuminate\Foundation\Http\FormRequest;

class OdsRequest extends FormRequest
{
    public function authorize(): bool
    {
        $od = $this->route('od');

        return $od ? $this->user()->can('update', $od) : true;
    }

    public function rules(): array
    {
        return [
            'numero' => ['required', 'integer', 'min:1', 'max:17'],
            'meta_codigo' => ['nullable', 'string', 'max:10'],
            'descripcion' => ['nullable', 'string'],
        ];
    }
}
