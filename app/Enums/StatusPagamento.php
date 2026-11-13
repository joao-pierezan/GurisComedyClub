<?php

namespace App\Enums;

enum StatusPagamento: string
{
    case PENDENTE = 'PENDENTE';
    case PAGO = 'PAGO';
    case RECUSADO = 'RECUSADO';
    case REEMBOLSADO = 'REEMBOLSADO';
}
