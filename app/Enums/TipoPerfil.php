<?php

namespace App\Enums;

enum TipoPerfil: string
{
    case ESPECTADOR = 'ESPECTADOR';
    case SOCIO = 'SOCIO';
    case COMEDIANTE = 'COMEDIANTE';
    case FUNCIONARIO = 'FUNCIONARIO';
    case ADMIN = 'ADMIN';
}
