<?php

namespace App\Enums;

enum MetodoPagamento: string
{
    case PIX = 'pix';
    case CARTAO_CREDITO = 'cartao_credito';
    case CARTAO_DEBITO = 'cartao_debito';
    case DINHEIRO = 'dinheiro';
}
