<?php

namespace App\Enums;

enum EstadoSeguimiento: string
{
    case SinRevisar = 'sin_revisar';
    case EnRevision = 'en_revision';
    case Observado = 'observado';
    case Aprobado = 'aprobado';

    public function etiqueta(): string
    {
        return match ($this) {
            self::SinRevisar => 'Sin revisar',
            self::EnRevision => 'En revisión',
            self::Observado => 'Observado',
            self::Aprobado => 'Aprobado',
        };
    }
}
