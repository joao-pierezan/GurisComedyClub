<?php

namespace App\Enums;

enum TipoIngresso: string
{
    case VIP_PLUS = 'vip_plus';
    case VIP = 'vip';
    case COMUM = 'comum';
}
