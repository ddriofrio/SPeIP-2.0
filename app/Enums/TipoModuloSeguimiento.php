<?php

namespace App\Enums;

enum TipoModuloSeguimiento: string
{
    case Proyecto = 'proyecto';
    case Meta = 'meta';
    case Indicador = 'indicador';
}
