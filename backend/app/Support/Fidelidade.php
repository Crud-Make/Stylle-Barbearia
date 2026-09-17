<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Programa de fidelidade: 3 atendimentos no mesmo mês (fuso de São Paulo) ganham um corte grátis.
 * Só conta; o resgate do brinde ainda não existe.
 */
final class Fidelidade
{
    /** Atendimentos no mês corrente que dão direito a um corte grátis. */
    public const int ATENDIMENTOS_POR_CORTE = 3;

    /**
     * Primeiro e último dia do mês de hoje em São Paulo, como "2026-09-01" e "2026-09-30".
     *
     * @return array{0: string, 1: string}
     */
    public static function mesCorrente(): array
    {
        $hoje = Hoje::data();

        return [$hoje->startOfMonth()->toDateString(), $hoje->endOfMonth()->toDateString()];
    }

    public static function ganhouCorte(int $atendimentosNoMes): bool
    {
        return $atendimentosNoMes >= self::ATENDIMENTOS_POR_CORTE;
    }
}
