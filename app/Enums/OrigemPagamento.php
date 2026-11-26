<?php

namespace App\Enums;

enum OrigemPagamento: string
{
    case INGRESSO = 'ingresso';
    case MENSALIDADE = 'mensalidade';

    public function label(): string
    {
        return match ($this) {
            self::INGRESSO => 'Ingresso',
            self::MENSALIDADE => 'Mensalidade',
        };
    }
}
