<?php

namespace App\Enums;

// Periodicidade da cobrança do plano VIP do sócio
enum TipoMensalidade: string
{
    case MENSAL = 'MENSAL';
    case TRIMESTRAL = 'TRIMESTRAL';
    case SEMESTRAL = 'SEMESTRAL';
    case ANUAL = 'ANUAL';

    public function label(): string
    {
        return match ($this) {
            self::MENSAL => 'Mensal',
            self::TRIMESTRAL => 'Trimestral',
            self::SEMESTRAL => 'Semestral',
            self::ANUAL => 'Anual',
        };
    }
}
