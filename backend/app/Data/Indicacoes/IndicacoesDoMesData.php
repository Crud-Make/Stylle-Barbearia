<?php

declare(strict_types=1);

namespace App\Data\Indicacoes;

use Spatie\LaravelData\Data;

/**
 * O mês ("2026-09") das indicações: o ranking dos clientes e as indicações, da mais nova para a mais
 * antiga.
 */
final class IndicacoesDoMesData extends Data
{
    /**
     * @param  array<int, ClienteNoRankingData>  $ranking
     * @param  array<int, IndicacaoDoMesData>  $indicacoes
     */
    public function __construct(
        public string $mes,
        public array $ranking,
        public array $indicacoes,
    ) {}
}
