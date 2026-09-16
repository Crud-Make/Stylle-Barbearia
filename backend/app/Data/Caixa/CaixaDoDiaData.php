<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use Spatie\LaravelData\Data;

/**
 * Tela do caixa: situação (null antes da abertura), entradas e saídas do dia, a conferência do
 * dinheiro (fundo de troco + entradas em dinheiro − saídas em dinheiro) e os atendimentos de hoje.
 */
final class CaixaDoDiaData extends Data
{
    /**
     * @param  array<int, EntradaPorFormaData>  $entradas
     * @param  array<int, SaidaDoCaixaData>  $saidas
     * @param  array<int, AtendimentoDoCaixaData>  $atendimentosDeHoje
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
        public array $atendimentosDeHoje,
    ) {}
}
