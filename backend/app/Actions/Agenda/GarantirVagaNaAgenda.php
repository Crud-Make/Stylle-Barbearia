<?php

declare(strict_types=1);

namespace App\Actions\Agenda;

use App\Enums\StatusAgendamento;
use App\Exceptions\HorarioIndisponivel;
use App\Models\Agendamento;
use App\Models\BloqueioAgenda;
use App\Models\HorarioTrabalho;
use App\Support\Hoje;
use Carbon\CarbonImmutable;

/**
 * Confere se um horário cabe na agenda do barbeiro: dia trabalhado, dentro da jornada, fora do
 * almoço, sem bloqueio e sem outro cliente. `ignorar` é o próprio horário ao remarcar.
 */
final class GarantirVagaNaAgenda
{
    public function handle(string $profissionalId, CarbonImmutable $inicio, CarbonImmutable $fim, ?string $ignorar = null): void
    {
        $local = $inicio->setTimezone(Hoje::FUSO);
        $jornada = HorarioTrabalho::query()
            ->where('profissional_id', $profissionalId)
            ->where('dia_semana', $local->dayOfWeek)
            ->first() ?? throw new HorarioIndisponivel('O barbeiro não trabalha neste dia.');

        $this->garantirDentroDaJornada($jornada, $local, $fim->setTimezone(Hoje::FUSO));

        if (BloqueioAgenda::query()->where('profissional_id', $profissionalId)->where('inicio', '<', $fim)->where('fim', '>', $inicio)->exists()) {
            throw new HorarioIndisponivel('O barbeiro está com a agenda bloqueada neste horário.');
        }

        $ocupado = Agendamento::query()
            ->where('profissional_id', $profissionalId)
            ->whereIn('status', [StatusAgendamento::Agendado, StatusAgendamento::Atendido])
            ->where('inicio', '<', $fim)
            ->where('fim', '>', $inicio)
            ->when($ignorar !== null, fn ($consulta) => $consulta->whereKeyNot($ignorar))
            ->exists();

        if ($ocupado) {
            throw new HorarioIndisponivel('Já tem cliente marcado neste horário.');
        }
    }

    private function garantirDentroDaJornada(HorarioTrabalho $jornada, CarbonImmutable $inicio, CarbonImmutable $fim): void
    {
        $de = $inicio->format('H:i:s');
        $ate = $fim->isSameDay($inicio) ? $fim->format('H:i:s') : '24:00:00';

        if ($de < $jornada->inicio || $ate > $jornada->fim) {
            throw new HorarioIndisponivel(sprintf('Fora do horário de trabalho (%s às %s).', substr($jornada->inicio, 0, 5), substr($jornada->fim, 0, 5)));
        }

        if ($jornada->almoco_inicio !== null && $jornada->almoco_fim !== null && $de < $jornada->almoco_fim && $ate > $jornada->almoco_inicio) {
            throw new HorarioIndisponivel(sprintf('Cai no almoço do barbeiro (%s às %s).', substr($jornada->almoco_inicio, 0, 5), substr($jornada->almoco_fim, 0, 5)));
        }
    }
}
