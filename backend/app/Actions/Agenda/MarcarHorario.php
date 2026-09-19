<?php

declare(strict_types=1);

namespace App\Actions\Agenda;

use App\Actions\Cadastros\SalvarCliente;
use App\Data\Agenda\MarcarHorarioData;
use App\Enums\StatusAgendamento;
use App\Exceptions\HorarioIndisponivel;
use App\Models\Agendamento;
use App\Models\Servico;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/**
 * Marca um horário para um barbeiro. O fim é o início mais a soma das durações dos serviços.
 * Recusa fora da jornada, no almoço, em bloqueio ou em cima de outro cliente. Idempotente pela
 * chave gerada na tela: o segundo envio devolve o horário já marcado (e não cadastra o cliente novo
 * duas vezes, porque o cadastro vai na mesma transação).
 */
final class MarcarHorario
{
    public function __construct(
        private readonly GarantirVagaNaAgenda $garantirVaga,
        private readonly SalvarCliente $salvarCliente,
    ) {}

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
        $this->garantirVaga->handle($dados->profissionalId, $inicio, $fim);

        try {
            return DB::transaction(function () use ($dados, $inicio, $fim, $servicos): Agendamento {
                $agendamento = Agendamento::query()->create([
                    'profissional_id' => $dados->profissionalId,
                    'cliente_id' => $this->clienteId($dados),
                    'inicio' => $inicio,
                    'fim' => $fim,
                    'status' => StatusAgendamento::Agendado,
                    'observacao' => $dados->observacao,
                    'chave_idempotencia' => $dados->chaveIdempotencia,
                    'estilo_de_corte_id' => $dados->estiloDeCorteId,
                    'origem' => $dados->origem,
                ]);
                $agendamento->servicos()->attach($servicos->modelKeys());

                return $agendamento;
            });
        } catch (QueryException $erro) {
            throw $erro->getCode() === self::SOBREPOSICAO ? new HorarioIndisponivel('Já tem cliente marcado neste horário.') : $erro;
        }
    }

    private function clienteId(MarcarHorarioData $dados): ?string
    {
        if ($dados->clienteId !== null || $dados->clienteNovo === null) {
            return $dados->clienteId;
        }

        return $this->salvarCliente->handle($dados->clienteNovo)->id;
    }
}
