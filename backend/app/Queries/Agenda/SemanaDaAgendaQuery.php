<?php

declare(strict_types=1);

namespace App\Queries\Agenda;

use App\Data\Agenda\DiaDaSemanaData;
use App\Enums\StatusAgendamento;
use App\Models\Agendamento;
use App\Models\HorarioTrabalho;
use App\Support\Hoje;
use Carbon\CarbonImmutable;

/**
 * A semana (segunda a domingo) do dia aberto na agenda: clientes marcados por dia e se alguém
 * atende. Duas consultas, sem gravar nada.
 *
 * Índices usados: agendamentos_inicio_idx, horarios_trabalho (profissional_id, dia_semana) unique.
 */
final class SemanaDaAgendaQuery
{
    /**
     * @return array<int, DiaDaSemanaData>
     */
    public function handle(CarbonImmutable $dia): array
    {
        $segunda = $dia->setTimezone(Hoje::FUSO)->startOfWeek(CarbonImmutable::MONDAY);
        $marcados = $this->marcadosPorDia($segunda);
        $diasQueAtendem = $this->diasQueAtendem();

        return array_map(function (int $i) use ($segunda, $marcados, $diasQueAtendem): DiaDaSemanaData {
            $data = $segunda->addDays($i);

            return new DiaDaSemanaData(
                data: $data->toDateString(),
                marcados: $marcados[$data->toDateString()] ?? 0,
                atende: in_array($data->dayOfWeek, $diasQueAtendem, true),
            );
        }, range(0, 6));
    }

    /**
     * @return array<string, int> "AAAA-MM-DD" → clientes marcados
     */
    private function marcadosPorDia(CarbonImmutable $segunda): array
    {
        $horarios = Agendamento::query()
            ->where('inicio', '>=', $segunda->utc())
            ->where('inicio', '<', $segunda->addWeek()->utc())
            ->whereNotIn('status', [StatusAgendamento::Cancelado, StatusAgendamento::Faltou])
            ->get(['inicio']);

        $marcados = [];

        foreach ($horarios as $horario) {
            $dia = $horario->inicio->setTimezone(Hoje::FUSO)->toDateString();
            $marcados[$dia] = ($marcados[$dia] ?? 0) + 1;
        }

        return $marcados;
    }

    /**
     * @return list<int> dias da semana (0 = domingo) com algum barbeiro ativo na jornada
     */
    private function diasQueAtendem(): array
    {
        $jornadas = HorarioTrabalho::query()
            ->whereHas('profissional', fn ($profissional) => $profissional->where('ativo', true)->where('faz_atendimento', true))
            ->get(['dia_semana']);

        return array_values(array_unique($jornadas->map(fn (HorarioTrabalho $jornada): int => $jornada->dia_semana)->all()));
    }
}
