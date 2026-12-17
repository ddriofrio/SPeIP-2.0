<?php

namespace App\Http\Requests\SuperAdmin;

use App\Rules\CorreoDominioInstitucional;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdministradorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esSuperAdmin() ?? false;
    }

    public function rules(): array
    {
        $entidad = $this->route('entidad');
        $admin = $this->isMethod('put') ? $entidad->administrador : null;

        return [
            'cedula' => ['required', 'digits:10', Rule::unique('users', 'cedula')->ignore($admin?->id)],
            'nombres' => ['required', 'string', 'max:150'],
            'apellidos' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($admin?->id),
                new CorreoDominioInstitucional($entidad->dominio),
            ],
            'cargo' => ['required', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:20'],
        ];
    }
}
