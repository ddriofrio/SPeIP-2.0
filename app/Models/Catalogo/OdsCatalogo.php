<?php

namespace App\Models\Catalogo;

use App\Models\Ods;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Objetivo oficial que pertenece a una agenda. */
class OdsCatalogo extends Model
{
    use HasFactory;

    protected $table = 'ods_catalogo';

    protected $fillable = [
        'agenda_id', 'numero', 'nombre', 'descripcion', 'estado',
    ];

    protected function casts(): array
    {
        return ['estado' => 'boolean'];
    }

    public function agenda(): BelongsTo
    {
        return $this->belongsTo(AgendaOds::class, 'agenda_id');
    }

    public function metas(): HasMany
    {
        return $this->hasMany(OdsMetaCatalogo::class, 'ods_catalogo_id');
    }

    public function registrosInstitucionales(): HasMany
    {
        return $this->hasMany(Ods::class, 'ods_catalogo_id');
    }
}
