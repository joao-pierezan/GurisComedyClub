<?php

namespace App\Enums;

enum StatusShow: string
{
    case AGENDADO = 'AGENDADO';
    case EM_ANDAMENTO = 'EM_ANDAMENTO';
    case ENCERRADO = 'ENCERRADO';
    case CANCELADO = 'CANCELADO';
}
