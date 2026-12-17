<?php

namespace App\Http\Requests\Admin;

use App\Models\Entidad;
use App\Rules\CorreoDominioInstitucional;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->route('user');

        $auth = $this->user();

        return $auth && ($user ? $auth->can('gestionar', $user) : $auth->esAdministrador());
    }

    public function rules(): array
    {
        $usuario = $this->route('user');
        $entidad = Entidad::findOrFail($this->user()->entidad_id);
        $rolesPermitidos = ['operativo', 'revisor_institucional', 'auditor_interno'];

        return [
            'cedula' => ['required', 'digits:10', Rule::unique('users', 'cedula')->ignore($usuario?->id)],
            'nombres' => ['required', 'string', 'max:150'],
            'apellidos' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($usuario?->id),
                new CorreoDominioInstitucional($entidad->dominio),
            ],
            'cargo' => ['required', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'rol_id' => [
                'required',
                Rule::exists('roles', 'id')->where(fn ($query) => $query->whereIn('nombre_rol', $rolesPermitidos)),
            ],
        ];
    }
}
