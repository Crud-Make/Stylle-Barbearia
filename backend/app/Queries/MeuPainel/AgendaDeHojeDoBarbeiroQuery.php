<?php

declare(strict_types=1);

namespace App\Queries\MeuPainel;

use App\Data\MeuPainel\HorarioDeHojeData;
use App\Enums\StatusAgendamento;
use App\Models\Agendamento;
use App\Models\Servico;
use App\Support\Hoje;

/**
 * Os horários de hoje de um barbeiro, em ordem de hora, sem os cancelados (que liberam a vaga),
 * com cliente, serviços e corte carregados junto.
 *
 * Índice usado: agendamentos_inicio_idx.
 */
final class AgendaDeHojeDoBarbeiroQuery
{
    /**
     * @return list<HorarioDeHojeData>
     */
    public function handle(string $profissionalId): array
    {
        $comeco = Hoje::data();

        return array_values(Agendamento::query()
            ->where('profissional_id', $profissionalId)
            ->where('inicio', '>=', $comeco->utc())
            ->where('inicio', '<', $comeco->addDay()->utc())
            ->where('status', '!=', StatusAgendamento::Cancelado)
            ->with(['cliente:id,nome', 'servicos:id,nome', 'estiloDeCorte:id,nome'])
            ->orderBy('inicio')
            ->get()
            ->map(fn (Agendamento $horario): HorarioDeHojeData => new HorarioDeHojeData(
                id: $horario->id,
                inicio: $horario->inicio->setTimezone(Hoje::FUSO)->format('H:i'),
                fim: $horario->fim->setTimezone(Hoje::FUSO)->format('H:i'),
                cliente: $horario->cliente->nome ?? $horario->observacao,
                servicos: array_values($horario->servicos->map(fn (Servico $servico): string => $servico->nome)->all()),
                corte: $horario->estiloDeCorte?->nome,
                status: $horario->status,
            ))
            ->all());
    }
}
