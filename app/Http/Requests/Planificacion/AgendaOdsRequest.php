<?php

namespace App\Http\Requests\Planificacion;

use App\Models\Catalogo\AgendaOds;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AgendaOdsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esSuperAdmin() ?? false;
    }

    public function rules(): array
    {
        /** @var AgendaOds|null $agenda */
        $agenda = $this->route('agenda');

        return [
            'nombre' => ['required', 'string', 'max:150', Rule::unique('ods_agendas', 'nombre')->ignore($agenda?->id)],
            'anio_inicio' => ['required', 'integer', 'min:1900', 'max:2200'],
            'anio_fin' => ['required', 'integer', 'gte:anio_inicio', 'max:2200'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
