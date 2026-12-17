<?php

namespace App\Http\Requests\Planificacion;

use App\Models\Catalogo\OdsMetaCatalogo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OdsMetaCatalogoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esSuperAdmin() ?? false;
    }

    public function rules(): array
    {
        $objetivoId = (int) $this->route('objetivo')?->id;

        /** @var OdsMetaCatalogo|null $meta */
        $meta = $this->route('meta');

        return [
            'codigo' => [
                'required',
                'string',
                'max:10',
                Rule::unique('ods_metas_catalogo', 'codigo')
                    ->where('ods_catalogo_id', $objetivoId)
                    ->ignore($meta?->id),
            ],
            'descripcion' => ['required', 'string', 'max:3000'],
            'estado' => ['required', 'boolean'],
        ];
    }
}
