<?php

declare(strict_types=1);

namespace App\Data\Painel;

use App\Enums\Papel;
use Spatie\LaravelData\Data;

/**
 * Os gráficos do painel: cortes por dia, como o dia foi pago e os horários mais cheios. Os campos
 * em centavos existem sempre aqui; quem os vê é decidido em paraPapel(), como no resumo do dia.
 */
final class GraficosDoPainelData extends Data
{
    /**
     * @param  array<int, DiaDoGraficoData>  $porDia
     * @param  array<int, FatiaDePagamentoData>  $formasDePagamento
     * @param  array<int, FaixaDeHorarioData>  $horarios
     * @param  array<int, DiaDoBarbeiroData>  $porBarbeiroPorDia
     */
    public function __construct(
        public array $porDia,
        public array $formasDePagamento,
        public array $horarios,
        public array $porBarbeiroPorDia,
    ) {}

    /**
     * Props para o front conforme o papel: só o dono vê os valores em R$; os outros veem as mesmas
     * barras em contagem de cortes.
     *
     * @return array<string, mixed>
     */
    public function paraPapel(Papel $papel): array
    {
        if ($papel === Papel::Dono) {
            return $this->toArray();
        }

        return [
            'porDia' => array_map(
                fn (DiaDoGraficoData $dia): array => array_diff_key($dia->toArray(), ['faturamentoCentavos' => 0]),
                $this->porDia,
            ),
            'formasDePagamento' => array_map(
                fn (FatiaDePagamentoData $fatia): array => array_diff_key($fatia->toArray(), ['valorCentavos' => 0]),
                $this->formasDePagamento,
            ),
            'horarios' => array_map(fn (FaixaDeHorarioData $faixa): array => $faixa->toArray(), $this->horarios),
            'porBarbeiroPorDia' => array_map(fn (DiaDoBarbeiroData $dia): array => $dia->toArray(), $this->porBarbeiroPorDia),
        ];
    }
}
