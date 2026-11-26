<?php

namespace App\Enums;

enum TipoIngresso: string
{
    case VIP_PLUS = 'vip_plus';
    case VIP = 'vip';
    case COMUM = 'comum';

    public function label(): string
    {
        return match ($this) {
            self::VIP_PLUS => 'VIP Plus',
            self::VIP => 'VIP',
            self::COMUM => 'Comum',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::VIP_PLUS => 'bg-warning text-dark',
            self::VIP => 'bg-info text-dark',
            self::COMUM => 'bg-dark border border-secondary text-light',
        };
    }
}
