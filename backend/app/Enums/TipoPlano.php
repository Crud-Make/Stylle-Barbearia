<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Combo do Clube de Vantagens (um saldo só, com sobrancelha grátis e extras pela metade) ou plano
 * mensal (saldo por serviço, sem as vantagens do Clube).
 */
enum TipoPlano: string
{
    case Combo = 'combo';
    case Mensal = 'mensal';
}
