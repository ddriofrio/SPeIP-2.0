<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InhabilitarRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($user = $this->route('user')) {
            return $this->user()->can('gestionar', $user);
        }

        // Caso Entidad: solo el superadministrador puede inhabilitarla.
        return $this->user()?->esSuperAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'motivo_baja' => ['required', 'string', 'min:10', 'max:500'],
        ];
    }
}
