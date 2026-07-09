<?php

namespace App\Http\Requests\Planificacion;

use Illuminate\Foundation\Http\FormRequest;

class OeiRequest extends FormRequest
{
    public function authorize(): bool
    {
        $oei = $this->route('oei');

        return $oei ? $this->user()->can('update', $oei) : true;
    }

    public function rules(): array
    {
        return [
            'opnd_id' => ['required', 'exists:opnds,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
        ];
    }
}
