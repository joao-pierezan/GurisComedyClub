<?php

namespace App\Enums;

enum TipoIngresso: string
{
    case COMUM = 'COMUM';
    case VIP = 'VIP';
    case VIP_PLUS = 'VIP_PLUS';
}
