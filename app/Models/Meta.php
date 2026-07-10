<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meta extends Model
{
    use HasFactory;

    protected $table = 'metas';

    protected $fillable = [
        'oei_id', 'nombre_meta', 'descripcion', 'linea_base', 'valor_actual', 'valor_esperado',
    ];

    protected function casts(): array
    {
        return [
            'linea_base' => 'decimal:2',
            'valor_actual' => 'decimal:2',
            'valor_esperado' => 'decimal:2',
        ];
    }

    public function oei()
    {
        return $this->belongsTo(Oei::class);
    }

    public function indicador()
    {
        return $this->hasOne(Indicador::class);
    }
}
