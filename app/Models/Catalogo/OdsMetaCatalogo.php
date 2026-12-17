<?php

namespace App\Models\Catalogo;

use App\Models\Ods;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/** Meta oficial que pertenece a un objetivo ODS del catálogo. */
class OdsMetaCatalogo extends Model
{
    use HasFactory;

    protected $table = 'ods_metas_catalogo';

    protected $fillable = [
        'ods_catalogo_id', 'codigo', 'descripcion', 'estado',
    ];

    protected function casts(): array
    {
        return ['estado' => 'boolean'];
    }

    public function ods(): BelongsTo
    {
        return $this->belongsTo(OdsCatalogo::class, 'ods_catalogo_id');
    }

    public function seleccionesInstitucionales(): BelongsToMany
    {
        return $this->belongsToMany(Ods::class, 'ods_meta', 'meta_catalogo_id', 'ods_id')
            ->withPivot(['codigo', 'descripcion'])
            ->withTimestamps();
    }
}
