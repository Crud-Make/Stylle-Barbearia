<?php

declare(strict_types=1);

namespace App\Data\Indicacoes;

use Spatie\LaravelData\Data;

/**
 * Um cliente no ranking de indicação do mês: a posição (quem empata divide), quantas pessoas trouxe
 * no mês, os pontos do mês e os pontos acumulados desde sempre.
 */
final class ClienteNoRankingData extends Data
{
    public function __construct(
        public int $posicao,
        public string $id,
        public string $nome,
        public int $indicacoes,
        public int $pontos,
        public int $pontosTotais,
    ) {}
}
