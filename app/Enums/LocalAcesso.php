<?php

namespace App\Enums;

enum LocalAcesso: string
{
    case PUBLICO = 'publico';
    case VIP = 'vip';
    case BASTIDORES = 'bastidores';
    case CAMARIM = 'camarim'; // Adicionado
}
