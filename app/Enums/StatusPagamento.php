<?php

namespace App\Enums;

enum StatusPagamento: string
{
    case PAGO = 'pago';
    case PENDENTE = 'pendente';
    case RECUSADO = 'recusado';
    case REEMBOLSADO = 'reembolsado';
}
