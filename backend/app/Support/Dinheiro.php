<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Conversão de dinheiro sem ponto flutuante: o banco guarda decimal com duas casas ("19.90") e
 * o front recebe centavos inteiros (1990).
 */
final class Dinheiro
{
    /**
     * "19.90" → 1990; "45" → 4500; "-1.5" → -150.
     */
    public static function centavos(string $decimal): int
    {
        $negativo = str_starts_with($decimal, '-');
        [$reais, $fracao] = array_pad(explode('.', ltrim($decimal, '-'), 2), 2, '');
        $centavos = (int) $reais * 100 + (int) str_pad(substr($fracao, 0, 2), 2, '0');

        return $negativo ? -$centavos : $centavos;
    }
}
