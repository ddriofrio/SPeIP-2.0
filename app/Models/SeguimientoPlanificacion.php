<?php

namespace App\Models;

use App\Enums\EstadoSeguimiento;
use App\Enums\TipoModuloSeguimiento;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SeguimientoPlanificacion extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'seguimientos_planificacion';

    protected $fillable = [
        'tipo_modulo',
        'proyecto_id',
        'meta_id',
        'indicador_id',
        'user_id',
        'avance_fisico',
        'estado_informe',
        'fecha_seguimiento',
        'observaciones',
        'imagenes',
    ];

    protected function casts(): array
    {
        return [
            'tipo_modulo' => TipoModuloSeguimiento::class,
            'avance_fisico' => 'decimal:2',
            'estado_informe' => EstadoSeguimiento::class,
            'fecha_seguimiento' => 'date',
            'imagenes' => 'array',
        ];
    }

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class);
    }

    public function meta(): BelongsTo
    {
        return $this->belongsTo(Meta::class);
    }

    public function indicador(): BelongsTo
    {
        return $this->belongsTo(Indicador::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
