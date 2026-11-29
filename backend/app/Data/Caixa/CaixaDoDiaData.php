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
        public int $faturamentoCentavos = 0,
        public ?int $ticketMedioCentavos = null,
        public ?int $comissoesCentavos = null,
        public ?int $lucroCentavos = null,
        /** Serviços lançados no fiado hoje: faturamento sim, dinheiro no caixa não (a receber). */
        public int $fiadoCentavos = 0,
        /** Parte do plano nos cortes de plano de hoje: faturamento sim, gaveta não (pago na venda do plano). */
        public int $planoCentavos = 0,
        /** Unidades de bebida do expositor vendidas no dia. */
        public int $bebidasVendidas = 0,
    ) {}

    /**
     * Cópia sem comissões e lucro, para quem não é dono (financeiro consolidado é só dele).
     */
    public function semLucro(): self
    {
        $copia = clone $this;
        $copia->comissoesCentavos = null;
        $copia->lucroCentavos = null;

        return $copia;
    }
}
