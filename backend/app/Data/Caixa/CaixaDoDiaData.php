<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use Spatie\LaravelData\Data;

/**
 * Tela do caixa: situação (null antes da abertura), entradas e saídas do dia e a conferência do
 * dinheiro (fundo de troco + entradas em dinheiro − saídas em dinheiro).
 */
final class CaixaDoDiaData extends Data
{
    /**
     * @param  array<int, EntradaPorFormaData>  $entradas
     * @param  array<int, SaidaDoCaixaData>  $saidas
     */
    public function __construct(
        public string $data,
        public ?SituacaoDoCaixaData $caixa,
        public int $atendimentos,
        public int $atendimentosDePlano,
        public array $entradas,
        public int $totalCentavos,
        public array $saidas,
        public int $totalSaidasCentavos,
        public int $saidasEmDinheiroCentavos,
        public int $saldoDoDiaCentavos,
        public int $dinheiroEsperadoCentavos,
        public ?int $diferencaCentavos,
    ) {}
}
