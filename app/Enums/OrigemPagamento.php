<?php

namespace App\Enums;

enum OrigemPagamento: string
{
    case INGRESSO = 'ingresso';
    case MENSALIDADE = 'mensalidade';
}
