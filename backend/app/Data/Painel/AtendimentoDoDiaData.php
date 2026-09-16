<?php

declare(strict_types=1);

namespace App\Data\Painel;

use Spatie\LaravelData\Data;

/**
 * Uma linha da lista de atendimentos do dia.
 */
final class AtendimentoDoDiaData extends Data
{
    public function __construct(
        public ?string $hora,
        public string $cliente,
        public string $barbeiro,
        public int $valorCentavos,
        public ?string $formaPagamento,
    ) {}
}
