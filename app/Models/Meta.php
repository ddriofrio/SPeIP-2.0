<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meta extends Model
{
    use HasFactory;

    protected $table = 'metas';

    protected $fillable = [
        'proyecto_id', 'oei_id', 'nombre_meta', 'descripcion', 'linea_base', 'valor_actual', 'valor_esperado',
    ];

    protected function casts(): array
    {
        return [
            'linea_base' => 'decimal:2',
            'valor_actual' => 'decimal:2',
            'valor_esperado' => 'decimal:2',
        ];
    }

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class);
    }

    // oei_id se deriva de proyecto->oei_id al crear la meta (ver MetaService).
    // Se mantiene la relación directa para no recorrer proyecto->oei en cada consulta.
    public function oei()
    {
        return $this->belongsTo(Oei::class);
    }

    public function indicador()
    {
        return $this->hasOne(Indicador::class);
    }

    public function seguimientos()
    {
        return $this->hasMany(SeguimientoPlanificacion::class);
    }
}
