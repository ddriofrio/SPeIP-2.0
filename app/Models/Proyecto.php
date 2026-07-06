<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Proyecto extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'proyectos';

    protected $fillable = [
        'opnd_id',
        'user_id',
        'cup',
        'nombre',
        'descripcion',
        'tipo_proyecto',
        'fecha_inicio',
        'fecha_fin',
        'monto_total',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'estado' => 'boolean',
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
            'monto_total' => 'decimal:2',
        ];
    }

    // ── Tipos de proyecto ─────────────────────────────────────────────────────
    public static function tipos(): array
    {
        return [
            'PIP' => 'Proyectos de Inversión Pública',
            'PDS' => 'Proyectos de Desarrollo Social',
            'PMI' => 'Proyectos de Modernización Institucional',
            'APP' => 'Asociaciones Público-Privadas',
        ];
    }

    // ── CUP autogenerado ──────────────────────────────────────────────────────
    public static function generarCup(?int $entidadId = null): string
    {
        $anio = date('Y');
        $siglas = 'ENT';

        if ($entidadId) {
            $entidad = Entidad::find($entidadId);
            if ($entidad) {
                $siglas = strtoupper(
                    substr(preg_replace('/[^A-Za-z]/', '', $entidad->razon_social), 0, 3)
                );
            }
        }

        $secuencial = str_pad(static::withTrashed()->count() + 1, 3, '0', STR_PAD_LEFT);

        return "CUP-{$anio}-{$siglas}-{$secuencial}";
    }

    // ── Duración ─────────────────────────────────────────────────────
    public function getDuracionAttribute(): int
    {
        return $this->fecha_inicio->diffInMonths($this->fecha_fin);
    }

    // ── RELACIONES ────────────────────────────────────────────────────────────
    public function opnd()
    {
        return $this->belongsTo(Opnd::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
