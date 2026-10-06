<?php

declare(strict_types=1);

namespace App\Queries\MeuPainel;

use App\Data\MeuPainel\MeuAtendimentoData;
use App\Models\Atendimento;
use App\Models\Servico;
use App\Support\Dinheiro;
use Carbon\CarbonImmutable;

/**
 * Os atendimentos de um barbeiro no período, do mais novo para o mais antigo, com o cliente e os
 * serviços carregados junto (sem N+1).
 *
 * Índice usado: atendimentos_profissional_data_idx.
 */
final class AtendimentosDoBarbeiroQuery
{
    /**
     * @return list<MeuAtendimentoData>
     */
    public function handle(string $profissionalId, CarbonImmutable $inicio, CarbonImmutable $fim): array
    {
        return array_values(Atendimento::query()
            ->where('profissional_id', $profissionalId)
            ->whereBetween('data', [$inicio->toDateString(), $fim->toDateString()])
            ->with(['cliente:id,nome', 'servicos' => fn ($servicos) => $servicos->select(['servicos.id', 'servicos.nome'])->orderBy('servicos.nome')])
            ->orderByDesc('data')
            ->orderByRaw('hora desc nulls last')
            ->orderByDesc('criado_em')
            ->get()
            ->map(fn (Atendimento $atendimento): MeuAtendimentoData => new MeuAtendimentoData(
                id: $atendimento->id,
                data: $atendimento->data->toDateString(),
                hora: $atendimento->hora === null ? null : substr($atendimento->hora, 0, 5),
                cliente: $atendimento->cliente?->nome,
                servicos: array_values($atendimento->servicos->map(fn (Servico $servico): string => $servico->nome)->all()),
                // O corte do plano vale a parte dele no plano, além do que foi pago.
                valorCentavos: Dinheiro::centavos($atendimento->valor) + Dinheiro::centavos($atendimento->valor_plano),
                formaPagamento: $atendimento->forma_pagamento,
                caixinhaCentavos: Dinheiro::centavos($atendimento->caixinha),
                infantil: $atendimento->infantil,
            ))
            ->all());
    }
}
