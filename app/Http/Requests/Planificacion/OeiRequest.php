<?php

namespace App\Http\Requests\Planificacion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OeiRequest extends FormRequest
{
    public function authorize(): bool
    {
        $oei = $this->route('oei');

        $user = $this->user();

        return $user && ($oei ? $user->can('update', $oei) : $user->esOperativo());
    }

    public function rules(): array
    {
        return [
            'opnd_id' => [
                'required',
                Rule::exists('opnds', 'id')->where(fn ($query) => $query
                    ->where('user_id', $this->user()->id)
                    ->where('estado', true)
                    ->whereNull('deleted_at')),
            ],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
        ];
    }
}
