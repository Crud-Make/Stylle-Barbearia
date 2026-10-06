<?php

declare(strict_types=1);

namespace App\Queries\MeuPainel;

use App\Data\MeuPainel\FaixaDeComissaoData;
use App\Models\Atendimento;
use App\Models\RegraComissao;
use App\Models\RegraComissaoFaixa;
use App\Support\PeriodoDaMeta;
use Carbon\CarbonImmutable;

/**
 * Em que faixa da regra de comissão o barbeiro está no período da regra (semana ou mês) que contém
 * o dia, e quantos atendimentos faltam para a próxima. Conta os atendimentos como o Acerto: todos
 * os fechados no caixa, inclusive os do plano. Sem regra (ou sem faixa), null.
 *
 * Índices usados: PK de regras_comissao, regras_comissao_faixas (profissional_id, a_partir_de),
 * atendimentos_profissional_data_idx.
 */
final class FaixaDeComissaoQuery
{
    public function handle(string $profissionalId, CarbonImmutable $dia): ?FaixaDeComissaoData
    {
        $regra = RegraComissao::query()
            ->with(['faixas' => fn ($faixas) => $faixas->orderBy('a_partir_de')])
            ->find($profissionalId);

        if ($regra === null || $regra->faixas->isEmpty()) {
            return null;
        }

        [$inicio, $fim] = PeriodoDaMeta::limites($regra->periodo->value, $dia);
        $atendimentos = Atendimento::query()
            ->where('profissional_id', $profissionalId)
            ->whereBetween('data', [$inicio->toDateString(), $fim->toDateString()])
            ->count();

        $atual = $regra->faixas->last(fn (RegraComissaoFaixa $faixa): bool => $faixa->a_partir_de <= $atendimentos);
        $proxima = $regra->faixas->first(fn (RegraComissaoFaixa $faixa): bool => $faixa->a_partir_de > $atendimentos);

        return new FaixaDeComissaoData(
            periodo: $regra->periodo,
            atendimentos: $atendimentos,
            percentual: $atual->percentual ?? '0.00',
            proximoPercentual: $proxima?->percentual,
            faltam: $proxima === null ? null : $proxima->a_partir_de - $atendimentos,
        );
    }
}
