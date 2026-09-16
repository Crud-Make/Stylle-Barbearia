<?php

declare(strict_types=1);

namespace App\Data\Expositor;

use Spatie\LaravelData\Data;

/**
 * Tela do expositor: bebidas com estoque, totais do topo e as últimas movimentações.
 */
final class SituacaoDoExpositorData extends Data
{
    /**
     * @param  array<int, BebidaDoExpositorData>  $bebidas
     * @param  array<int, MovimentoDoExpositorData>  $movimentos
     */
    public function __construct(
        public array $bebidas,
        public int $totalDeItens,
        public int $precisamDeReposicao,
        public array $movimentos,
    ) {}
}
