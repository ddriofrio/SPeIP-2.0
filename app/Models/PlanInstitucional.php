<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlanInstitucional extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'planes_institucionales';

    protected $fillable = [
        'entidad_id', 'user_id', 'nombre',
        'descripcion', 'mision', 'vision',
        'anio_inicio', 'anio_fin', 'estado',
    ];

    protected function casts(): array
    {
        return ['estado' => 'boolean'];
    }

    public function entidad()
    {
        return $this->belongsTo(Entidad::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function opnds()
    {
        return $this->hasMany(Opnd::class, 'plan_id');
    }

    /** Los ODS a los que este plan contribuye. */
    public function ods()
    {
        return $this->belongsToMany(Ods::class, 'plan_ods', 'plan_id', 'ods_id')->withTimestamps();
    }

    public function scopeVigente(Builder $query)
    {
        return $query->where('estado', true);
    }
}
