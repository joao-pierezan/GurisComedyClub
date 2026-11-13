<?php

namespace App\Enums;

enum TipoPerfil: string
{
    case ADMIN = 'ADMIN';
    case FUNCIONARIO = 'FUNCIONARIO';
    case COMEDIANTE = 'COMEDIANTE';
    case SOCIO = 'SOCIO';
    case ESPECTADOR = 'ESPECTADOR';
}
?>