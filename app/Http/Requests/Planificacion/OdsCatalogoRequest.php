<?php

namespace App\Http\Requests\Planificacion;

use App\Models\Catalogo\OdsCatalogo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OdsCatalogoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esSuperAdmin() ?? false;
    }

    public function rules(): array
    {
        $agendaId = (int) $this->route('agenda')?->id;

        /** @var OdsCatalogo|null $objetivo */
        $objetivo = $this->route('objetivo');

        return [
            'numero' => [
                'required',
                'integer',
                'min:1',
                'max:17',
                Rule::unique('ods_catalogo', 'numero')
                    ->where('agenda_id', $agendaId)
                    ->ignore($objetivo?->id),
            ],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'estado' => ['required', 'boolean'],
        ];
    }
}
