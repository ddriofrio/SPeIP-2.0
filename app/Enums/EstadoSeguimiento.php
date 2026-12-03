<?php

namespace App\Enums;

enum EstadoSeguimiento: string
{
    case SinRevisar = 'sin_revisar';
    case EnRevision = 'en_revision';
    case Observado = 'observado';
    case Aprobado = 'aprobado';
}
