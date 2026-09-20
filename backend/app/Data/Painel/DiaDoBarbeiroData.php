<?php

declare(strict_types=1);

namespace App\Data\Painel;

use Spatie\LaravelData\Data;

/**
 * Quantos cortes um barbeiro fez num dia. Alimenta o mini-gráfico do cartão dele; dia sem corte
 * não vem do banco e a tela completa com zero.
 */
final class DiaDoBarbeiroData extends Data
{
    public function __construct(
        public string $profissionalId,
        public string $data,
        public int $atendimentos,
    ) {}
}
