<?php

namespace App\Http\Requests\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EntidadRequest extends FormRequest
{
    public const TIPOS = [
        'Función Ejecutiva', 'Función del Estado', 'Empresas Públicas',
        'Entidades Financieras Públicas', 'Instituciones de Seguridad Social', 'GAD',
    ];

    public function authorize(): bool
    {
        return $this->user()?->esSuperAdmin() ?? false;
    }

    public function rules(): array
    {
        $rules = [
            'razon_social' => ['required', 'string', 'max:255'],
            'tipo_entidad' => ['required', Rule::in(self::TIPOS)],
            'correo_institucional' => ['required', 'email', 'max:255'],
        ];

        // El RUC solo se valida (y es único) al crear; no se edita después.
        if (! $this->route('entidad')) {
            $rules['ruc'] = ['required', 'digits:13', 'unique:entidades,ruc'];
        }

        return $rules;
    }
}
