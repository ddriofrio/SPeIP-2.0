<?php

namespace App\Models;

use App\Models\Catalogo\OdsCatalogo;
use App\Models\Catalogo\OdsMetaCatalogo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ods extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ods_entidad';

    protected $fillable = [
        'user_id', 'ods_catalogo_id', 'numero', 'nombre', 'descripcion', 'estado',
    ];

    protected function casts(): array
    {
        return ['estado' => 'boolean'];
    }

    public function catalogoOds(): BelongsTo
    {
        return $this->belongsTo(OdsCatalogo::class, 'ods_catalogo_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Las metas oficiales que este ODS institucional tiene seleccionadas. */
    public function metasSeleccionadas(): BelongsToMany
    {
        return $this->belongsToMany(OdsMetaCatalogo::class, 'ods_meta', 'ods_id', 'meta_catalogo_id')
            ->withPivot(['codigo', 'descripcion'])
            ->withTimestamps();
    }
}
