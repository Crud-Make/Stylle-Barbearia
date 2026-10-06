<?php

declare(strict_types=1);

namespace App\Data\MeuPainel;

use App\Enums\Periodo;
use Spatie\LaravelData\Data;

/**
 * Onde o barbeiro está na regra de comissão: atendimentos no período da regra (semana ou mês), o
 * percentual da faixa alcançada ("50.00") e, se houver faixa acima, o percentual dela e quantos
 * atendimentos faltam para chegar lá (null na faixa mais alta).
 */
final class FaixaDeComissaoData extends Data
{
    public function __construct(
        public Periodo $periodo,
        public int $atendimentos,
        public string $percentual,
        public ?string $proximoPercentual,
        public ?int $faltam,
    ) {}
}
