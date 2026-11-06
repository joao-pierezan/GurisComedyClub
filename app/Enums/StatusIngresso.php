<?php

namespace App\Enums;

enum StatusIngresso: string
{
    case EM_NEGOCIACAO = 'EM_NEGOCIACAO';
    case CONFIRMADA = 'CONFIRMADA';
    case CANCELADA = 'CANCELADA';
    case UTILIZADA = 'UTILIZADA';

    /**
     * Status em que a reserva ainda ocupa o espaço (mesa/camarote) no show.
     * Deve permanecer igual ao filtro da coluna gerada na migration de ingressos_reservas.
     *
     * @return array<int, self>
     */
    public static function ocupamEspaco(): array
    {
        return [self::EM_NEGOCIACAO, self::CONFIRMADA, self::UTILIZADA];
    }
}
