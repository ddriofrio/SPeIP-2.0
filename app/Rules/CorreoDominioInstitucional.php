<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Verifica que un correo pertenezca al dominio institucional de una Entidad.
 * Centraliza una regla que antes estaba duplicada como closure en 4 lugares
 * (EntidadController::storeAdmin/updateAdmin, UsuarioController::store/update).
 */
class CorreoDominioInstitucional implements ValidationRule
{
    public function __construct(private readonly ?string $dominio) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $this->dominio) {
            return;
        }

        if (! str_ends_with($value, '@'.$this->dominio)) {
            $fail("El correo debe pertenecer al dominio institucional @{$this->dominio}");
        }
    }
}
