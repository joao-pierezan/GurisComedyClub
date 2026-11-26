<?php

namespace App\Enums;

enum StatusIngresso: string
{
    case CONFIRMADA = 'confirmada';
    case UTILIZADA = 'utilizada';
    case CANCELADA = 'cancelada';
    case EM_NEGOCIACAO = 'em_negociacao';

    public function label(): string
    {
        return match ($this) {
            self::CONFIRMADA => 'Confirmada',
            self::UTILIZADA => 'Utilizada',
            self::CANCELADA => 'Cancelada',
            self::EM_NEGOCIACAO => 'Em Negociação',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::CONFIRMADA => 'bg-success',
            self::UTILIZADA => 'bg-primary',
            self::CANCELADA => 'bg-danger',
            self::EM_NEGOCIACAO => 'bg-warning text-dark',
        };
    }
}
