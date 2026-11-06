<?php

namespace App\Enums;

enum MetodoPagamento: string
{
    case PIX = 'PIX';
    case CARTAO_CREDITO = 'CARTAO_CREDITO';
    case CARTAO_DEBITO = 'CARTAO_DEBITO';
    case DINHEIRO = 'DINHEIRO';
}
