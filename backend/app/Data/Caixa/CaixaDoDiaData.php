<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use Spatie\LaravelData\Data;

/**
 * Tela do caixa: situação (null antes da abertura), entradas do dia, conferência do dinheiro e a
 * lista dos atendimentos lançados hoje.
 */
final class CaixaDoDiaData extends Data
{
    /**
     * @param  array<int, EntradaPorFormaData>  $entradas
     * @param  array<int, AtendimentoDoCaixaData>  $atendimentosDeHoje
     */
    public function __construct(
        public string $data,
        public ?SituacaoDoCaixaData $caixa,
        public int $atendimentos,
        public int $atendimentosDePlano,
        public array $entradas,
        public int $totalCentavos,
        public int $dinheiroEsperadoCentavos,
        public ?int $diferencaCentavos,
        public array $atendimentosDeHoje,
    ) {}
}
