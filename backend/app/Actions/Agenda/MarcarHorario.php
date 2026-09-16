<?php

declare(strict_types=1);

namespace App\Actions\Agenda;

use App\Data\Agenda\MarcarHorarioData;
use App\Enums\StatusAgendamento;
use App\Exceptions\HorarioIndisponivel;
use App\Models\Agendamento;
use App\Models\BloqueioAgenda;
use App\Models\HorarioTrabalho;
use App\Models\Servico;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/**
 * Marca um horário para um barbeiro. O fim é o início mais a soma das durações dos serviços.
 * Recusa fora da jornada, no almoço, em bloqueio ou em cima de outro cliente. Idempotente pela
 * chave gerada na tela: o segundo envio devolve o horário já marcado.
 */
final class MarcarHorario
{
    /** Violação da exclusão agendamentos_sem_conflito (dois envios ao mesmo tempo). */
    private const string SOBREPOSICAO = '23P01';

    public function handle(MarcarHorarioData $dados): Agendamento
    {
        $existente = Agendamento::query()->where('chave_idempotencia', $dados->chaveIdempotencia)->first();

        if ($existente !== null) {
            return $existente;
        }

        $servicos = Servico::query()->whereIn('id', $dados->servicoIds)->get(['id', 'duracao_min']);
        // Em UTC: o Eloquent grava e compara a data sem o fuso.
        $inicio = $dados->inicio->utc();
        $fim = $inicio->addMinutes($servicos->sum(fn (Servico $servico): int => $servico->duracao_min));
        $this->garantirQueCabe($dados->profissionalId, $inicio, $fim);

        try {
            return DB::transaction(function () use ($dados, $inicio, $fim, $servicos): Agendamento {
                $agendamento = Agendamento::query()->create([
                    'profissional_id' => $dados->profissionalId,
                    'cliente_id' => $dados->clienteId,
                    'inicio' => $inicio,
                    'fim' => $fim,
                    'status' => StatusAgendamento::Agendado,
                    'observacao' => $dados->observacao,
                    'chave_idempotencia' => $dados->chaveIdempotencia,
                ]);
                $agendamento->servicos()->attach($servicos->modelKeys());

                return $agendamento;
            });
        } catch (QueryException $erro) {
            throw $erro->getCode() === self::SOBREPOSICAO ? new HorarioIndisponivel('Já tem cliente marcado neste horário.') : $erro;
        }
    }

    private function garantirQueCabe(string $profissionalId, CarbonImmutable $inicio, CarbonImmutable $fim): void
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

        if (Agendamento::query()->where('profissional_id', $profissionalId)->whereIn('status', [StatusAgendamento::Agendado, StatusAgendamento::Atendido])->where('inicio', '<', $fim)->where('fim', '>', $inicio)->exists()) {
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
