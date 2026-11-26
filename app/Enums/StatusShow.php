<?php

namespace App\Enums;

enum StatusShow: string
{
    case AGENDADO = 'AGENDADO';
    case EM_ANDAMENTO = 'EM_ANDAMENTO';
    case ENCERRADO = 'ENCERRADO';
    case CANCELADO = 'CANCELADO';

    public function label(): string
    {
        return match ($this) {
            self::AGENDADO => 'Agendado',
            self::EM_ANDAMENTO => 'Em Andamento',
            self::ENCERRADO => 'Encerrado',
            self::CANCELADO => 'Cancelado',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::AGENDADO => 'bg-warning text-dark',
            self::EM_ANDAMENTO => 'bg-info text-dark',
            self::ENCERRADO => 'bg-secondary',
            self::CANCELADO => 'bg-danger',
        };
    }
}
