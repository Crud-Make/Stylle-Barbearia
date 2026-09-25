<?php

declare(strict_types=1);

namespace App\Data\Cadastros;

use Spatie\LaravelData\Data;

/**
 * Um barbeiro num pódio do mês: a posição (quem empata divide a mesma), quem é e o número que o pôs
 * ali (atendimentos, serviços ou centavos faturados; null quando o R$ não pode ser visto).
 */
final class PosicaoNoRankingData extends Data
{
    public function __construct(
        public int $posicao,
        public string $id,
        public string $nome,
        public ?string $fotoUrl,
        public ?int $valor,
    ) {}
}
