<?php

declare(strict_types=1);

namespace App\Data\Combos;

use Spatie\LaravelData\Data;

/**
 * Combo do Clube de Vantagens à venda: preço em centavos, quantos usos e o serviço que ele cobre.
 */
final class ComboData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public int $precoCentavos,
        public int $usos,
        public string $servico,
    ) {}
}
