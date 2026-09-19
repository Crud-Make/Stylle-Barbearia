<?php

declare(strict_types=1);

namespace App\Queries\Cadastros;

use App\Data\Cadastros\NumerosDaAgendaData;
use App\Models\Agendamento;
use App\Support\Hoje;
use Carbon\CarbonImmutable;

/**
 * Horários do mês por barbeiro (marcados, atendidos, faltas e desmarcados), numa consulta só. O mês
 * vai do dia 1 à meia-noite no fuso da barbearia até o dia 1 do mês seguinte.
 *
 * Índice usado: agendamentos (profissional_id, inicio).
 */
final class NumerosDaAgendaQuery
{
    /**
     * @return array<string, NumerosDaAgendaData> pelo id do barbeiro; quem não teve horário fica de fora
     */
    public function handle(CarbonImmutable $mes, ?string $profissionalId = null): array
    {
        $comeco = CarbonImmutable::create($mes->year, $mes->month, 1, 0, 0, 0, Hoje::FUSO) ?? abort(500);
        $numeros = [];

        $linhas = Agendamento::query()
            ->toBase()
            ->where('inicio', '>=', $comeco->utc())
            ->where('inicio', '<', $comeco->addMonth()->utc())
            ->when($profissionalId !== null, fn ($query) => $query->where('profissional_id', $profissionalId))
            ->groupBy('profissional_id')
            ->selectRaw("profissional_id, count(*) as marcados, count(*) filter (where status = 'atendido') as atendidos, count(*) filter (where status = 'faltou') as faltas, count(*) filter (where status = 'cancelado') as desmarcados")
            ->get();

        foreach ($linhas as $linha) {
            $numeros[(string) $linha->profissional_id] = new NumerosDaAgendaData(
                marcados: self::inteiro($linha->marcados),
                atendidos: self::inteiro($linha->atendidos),
                faltas: self::inteiro($linha->faltas),
                desmarcados: self::inteiro($linha->desmarcados),
            );
        }

        return $numeros;
    }

    private static function inteiro(mixed $valor): int
    {
        return is_numeric($valor) ? (int) $valor : 0;
    }
}
