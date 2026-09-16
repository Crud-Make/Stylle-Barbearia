<?php

declare(strict_types=1);

namespace App\Data\Expositor;

use Spatie\LaravelData\Data;

/**
 * Bebida no estoque mínimo ou abaixo, para o aviso do painel ("Uva: 1 de 3").
 */
final class EstoqueBaixoData extends Data
{
    public function __construct(
        public string $nome,
        public int $estoque,
        public int $estoqueMinimo,
    ) {}
}
