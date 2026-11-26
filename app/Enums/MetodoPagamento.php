<?php

namespace App\Enums;

enum MetodoPagamento: string
{
    case PIX = 'pix';
    case CARTAO_CREDITO = 'cartao_credito';
    case CARTAO_DEBITO = 'cartao_debito';
    case DINHEIRO = 'dinheiro';

    public function label(): string
    {
        return match ($this) {
            self::PIX => 'PIX',
            self::CARTAO_CREDITO => 'Cartão de Crédito',
            self::CARTAO_DEBITO => 'Cartão de Débito',
            self::DINHEIRO => 'Dinheiro',
        };
    }
}
