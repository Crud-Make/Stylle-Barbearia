<?php

declare(strict_types=1);

namespace App\Data\Combos;

use Spatie\LaravelData\Data;

/**
 * Combo do Clube de Vantagens ou plano mensal à venda: preço em centavos, quantos usos e o que ele
 * cobre ("Cabelo" no combo; "4× Barba + 4× Cabelo" no plano mensal).
 */
final class ComboData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public int $precoCentavos,
        public int $usos,
        public string $servico,
        public bool $mensal = false,
    ) {}
}
