<?php

namespace App\Enums;

enum OrigemPagamento: string
{
    case INGRESSO = 'INGRESSO';
    case MENSALIDADE = 'MENSALIDADE';
}
