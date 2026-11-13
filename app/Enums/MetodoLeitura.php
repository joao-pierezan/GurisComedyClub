<?php

namespace App\Enums;

enum MetodoLeitura: string
{
    case QR = 'qr';
    case MANUAL = 'manual';
    case BIOMETRIA = 'biometria'; // Adicionado
}
