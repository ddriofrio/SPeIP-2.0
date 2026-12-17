<?php

namespace App\Models\Catalogo;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Versión de la agenda oficial, por ejemplo, Agenda 2030. */
class AgendaOds extends Model
{
    use HasFactory;

    protected $table = 'ods_agendas';

    protected $fillable = [
        'nombre', 'anio_inicio', 'anio_fin', 'descripcion', 'estado',
    ];

    protected function casts(): array
    {
        return ['estado' => 'boolean'];
    }

    public function objetivos(): HasMany
    {
        return $this->hasMany(OdsCatalogo::class, 'agenda_id');
    }
}
