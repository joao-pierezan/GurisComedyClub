<?php

namespace App\Enums;

enum StatusIngresso: string
{
    case CONFIRMADA = 'confirmada';
    case UTILIZADA = 'utilizada';
    case CANCELADA = 'cancelada';
    case EM_NEGOCIACAO = 'em_negociacao';
}
