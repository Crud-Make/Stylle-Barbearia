<?php

declare(strict_types=1);

namespace App\Queries\Cadastros;

use App\Data\Cadastros\HorarioDoBarbeiroData;
use App\Enums\StatusAgendamento;
use App\Models\Agendamento;
use App\Models\Profissional;
use App\Support\Hoje;

/**
 * Os próximos horários ainda marcados com o barbeiro, a partir de agora, até dez.
 *
 * Índice usado: agendamentos (profissional_id, inicio).
 */
final class ProximosHorariosQuery
{
    private const int LIMITE = 10;

    /**
     * @return array<int, HorarioDoBarbeiroData>
     */
    public function handle(Profissional $profissional): array
    {
        return Agendamento::query()
            ->where('profissional_id', $profissional->id)
            ->where('status', StatusAgendamento::Agendado)
            ->where('inicio', '>=', now())
            ->with(['cliente:id,nome', 'servicos:id,nome'])
            ->orderBy('inicio')
            ->limit(self::LIMITE)
            ->get()
            ->map(function (Agendamento $horario): HorarioDoBarbeiroData {
                $inicio = $horario->inicio->setTimezone(Hoje::FUSO);

                return new HorarioDoBarbeiroData(
                    id: $horario->id,
                    data: $inicio->toDateString(),
                    inicio: $inicio->format('H:i'),
                    cliente: $horario->cliente?->nome,
                    servicos: $horario->servicos->pluck('nome')->implode(' + '),
                );
            })
            ->all();
    }
}
