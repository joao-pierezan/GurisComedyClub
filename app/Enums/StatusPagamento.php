<?php

namespace App\Enums;

enum StatusPagamento: string
{
    case PAGO = 'pago';
    case PENDENTE = 'pendente';
    case RECUSADO = 'recusado';
    case REEMBOLSADO = 'reembolsado';

    public function label(): string
    {
        return match ($this) {
            self::PAGO => 'Pago',
            self::PENDENTE => 'Pendente',
            self::RECUSADO => 'Recusado',
            self::REEMBOLSADO => 'Reembolsado',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::PAGO => 'bg-success',
            self::PENDENTE => 'bg-warning text-dark',
            self::RECUSADO => 'bg-danger',
            self::REEMBOLSADO => 'bg-secondary',
        };
    }
}
