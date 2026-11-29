<?php

declare(strict_types=1);

namespace App\Actions\Agenda;

use App\Actions\Agendar\ExpirarReservasVencidas;
use App\Data\Agenda\RemarcarHorarioData;
use App\Exceptions\HorarioIndisponivel;
use App\Models\Agendamento;
use Illuminate\Database\QueryException;

/**
 * Move um horário ainda marcado para outra hora e/ou outro barbeiro, mantendo a duração. Recusa o
 * que não cabe na agenda de destino. Repetir o envio não muda nada: o horário já está lá.
 */
final class RemarcarHorario
{
    /** Violação da exclusão agendamentos_sem_conflito (dois envios ao mesmo tempo). */
    private const string SOBREPOSICAO = '23P01';

    public function __construct(
        private readonly GarantirVagaNaAgenda $garantirVaga,
        private readonly ExpirarReservasVencidas $expirarReservas,
    ) {}

    public function handle(Agendamento $agendamento, RemarcarHorarioData $dados): Agendamento
    {
        if (! $agendamento->estaMarcado()) {
            throw new HorarioIndisponivel('Só dá para mover horário ainda marcado.');
        }

        // Em UTC: o Eloquent grava e compara a data sem o fuso.
        $inicio = $dados->inicio->utc();
        $fim = $inicio->addSeconds((int) $agendamento->inicio->diffInSeconds($agendamento->fim));

        if ($agendamento->profissional_id === $dados->profissionalId && $agendamento->inicio->equalTo($inicio)) {
            return $agendamento;
        }

        $this->expirarReservas->handle($dados->profissionalId);
        $this->garantirVaga->handle($dados->profissionalId, $inicio, $fim, ignorar: $agendamento->id);

        try {
            $agendamento->update(['profissional_id' => $dados->profissionalId, 'inicio' => $inicio, 'fim' => $fim]);
        } catch (QueryException $erro) {
            throw $erro->getCode() === self::SOBREPOSICAO ? new HorarioIndisponivel('Já tem cliente marcado neste horário.') : $erro;
        }

        return $agendamento;
    }
}
