<?php

declare(strict_types=1);

namespace App\Queries\Agendar;

use App\Enums\StatusAgendamento;
use App\Models\Agendamento;
use App\Models\BloqueioAgenda;
use App\Models\HorarioTrabalho;
use App\Models\Servico;
use App\Support\Hoje;
use App\Support\JanelaDoLink;
use Carbon\CarbonImmutable;

/**
 * Horários (HH:MM) em que os serviços escolhidos cabem inteiros na agenda do barbeiro num dia:
 * dentro da jornada, fora do almoço, sem bloqueio, sem outro cliente e respeitando a janela do link.
 * É só a vitrine: quem garante a vaga na hora de marcar é GarantirVagaNaAgenda.
 *
 * Índices usados: horarios_trabalho (profissional_id, dia_semana) unique, agendamentos_profissional_inicio_idx.
 */
final class HorariosLivresQuery
{
    /**
     * @param  list<string>  $servicoIds
     * @return array<int, string>
     */
    public function handle(?string $profissionalId, ?CarbonImmutable $dia, array $servicoIds): array
    {
        $duracao = (int) Servico::query()->where('ativo', true)->whereIn('id', $servicoIds)->sum('duracao_min');

        if ($profissionalId === null || $dia === null || $duracao === 0 || ! JanelaDoLink::abreNoDia($dia)) {
            return [];
        }

        $comeco = $dia->setTimezone(Hoje::FUSO)->startOfDay();
        $jornada = HorarioTrabalho::query()->where('profissional_id', $profissionalId)->where('dia_semana', $comeco->dayOfWeek)->first();

        return $jornada === null ? [] : $this->livres($jornada, $comeco, $duracao);
    }

    /**
     * @return array<int, string>
     */
    private function livres(HorarioTrabalho $jornada, CarbonImmutable $comeco, int $duracao): array
    {
        $ocupados = $this->ocupados($jornada, $comeco);
        $primeiro = JanelaDoLink::primeiroInicio();
        $ultimoFim = $comeco->setTimeFromTimeString($jornada->fim);
        $livres = [];

        for ($inicio = $comeco->setTimeFromTimeString($jornada->inicio); $inicio->addMinutes($duracao) <= $ultimoFim; $inicio = $inicio->addMinutes(JanelaDoLink::PASSO_MIN)) {
            if ($inicio >= $primeiro && self::semConflito($inicio, $inicio->addMinutes($duracao), $ocupados)) {
                $livres[] = $inicio->format('H:i');
            }
        }

        return $livres;
    }

    /**
     * Faixas já tomadas no dia: almoço, bloqueios e horários que ocupam a agenda.
     *
     * @return list<array{CarbonImmutable, CarbonImmutable}>
     */
    private function ocupados(HorarioTrabalho $jornada, CarbonImmutable $comeco): array
    {
        $fimDoDia = $comeco->addDay();
        $faixas = [];

        if ($jornada->almoco_inicio !== null && $jornada->almoco_fim !== null) {
            $faixas[] = [$comeco->setTimeFromTimeString($jornada->almoco_inicio), $comeco->setTimeFromTimeString($jornada->almoco_fim)];
        }

        $marcados = Agendamento::query()
            ->where('profissional_id', $jornada->profissional_id)
            ->whereIn('status', [StatusAgendamento::Agendado, StatusAgendamento::Atendido])
            ->where('inicio', '<', $fimDoDia->utc())
            ->where('fim', '>', $comeco->utc())
            ->get(['inicio', 'fim']);
        $bloqueios = BloqueioAgenda::query()
            ->where('profissional_id', $jornada->profissional_id)
            ->where('inicio', '<', $fimDoDia->utc())
            ->where('fim', '>', $comeco->utc())
            ->get(['inicio', 'fim']);

        foreach ([...$marcados, ...$bloqueios] as $faixa) {
            $faixas[] = [$faixa->inicio, $faixa->fim];
        }

        return $faixas;
    }

    /**
     * @param  list<array{CarbonImmutable, CarbonImmutable}>  $ocupados
     */
    private static function semConflito(CarbonImmutable $inicio, CarbonImmutable $fim, array $ocupados): bool
    {
        foreach ($ocupados as [$de, $ate]) {
            if ($inicio < $ate && $fim > $de) {
                return false;
            }
        }

        return true;
    }
}
