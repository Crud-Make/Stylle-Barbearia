<?php

declare(strict_types=1);

namespace App\Queries\Cadastros;

use App\Data\Cadastros\CorteFeitoData;
use App\Models\Atendimento;
use App\Models\Profissional;
use Carbon\CarbonImmutable;

/**
 * Cada corte que o barbeiro fechou no caixa no mês, do mais recente ao mais antigo, com cliente,
 * serviços e o estilo do cardápio.
 *
 * Índice usado: atendimentos (profissional_id, data).
 */
final class CortesFeitosQuery
{
    /**
     * @return array<int, CorteFeitoData>
     */
    public function handle(Profissional $profissional, CarbonImmutable $mes): array
    {
        return Atendimento::query()
            ->where('profissional_id', $profissional->id)
            ->whereBetween('data', [$mes->startOfMonth()->toDateString(), $mes->endOfMonth()->toDateString()])
            ->with(['cliente:id,nome', 'servicos:id,nome', 'estiloDeCorte:id,nome'])
            ->orderByDesc('data')
            ->orderByRaw('hora desc nulls last')
            ->get()
            ->map(fn (Atendimento $corte): CorteFeitoData => new CorteFeitoData(
                id: $corte->id,
                data: $corte->data->toDateString(),
                hora: $corte->hora === null ? null : substr($corte->hora, 0, 5),
                cliente: $corte->cliente?->nome,
                servicos: $corte->servicos->pluck('nome')->implode(' + '),
                corte: $corte->estiloDeCorte?->nome,
            ))
            ->all();
    }
}
