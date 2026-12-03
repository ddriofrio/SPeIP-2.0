<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bitacora extends Model
{
    protected $table = 'bitacora';

    protected $fillable = [
        'usuario_id',
        'entidad_id',
        'modulo',
        'accion',
        'metodo_http',
        'ruta',
        'url',
        'codigo_respuesta',
        'ip',
        'user_agent',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function entidad(): BelongsTo
    {
        return $this->belongsTo(Entidad::class);
    }
}
