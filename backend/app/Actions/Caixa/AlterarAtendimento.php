<?php

declare(strict_types=1);

namespace App\Actions\Caixa;

use App\Actions\Cadastros\GarantirCliente;
use App\Data\Caixa\AlterarAtendimentoData;
use App\Models\Atendimento;
use App\Models\User;
use App\Support\Dinheiro;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

/**
 * Corrige um atendimento já lançado (canetinha do caixa): barbeiro, serviços, valor, forma de
 * pagamento, caixinha, cliente e observação. Os preços do pivot são recongelados sobre o novo valor
 * e fica registrado quem alterou e quando. O caixa do dia recalcula sozinho, porque soma os
 * atendimentos. Repetir a mesma alteração dá o mesmo resultado.
 */
final class AlterarAtendimento
{
    public function __construct(
        private readonly CongelarPrecosDosServicos $congelarPrecos,
        private readonly GarantirCliente $garantirCliente,
    ) {}

    public function handle(Atendimento $atendimento, AlterarAtendimentoData $dados, User $quem): Atendimento
    {
        return DB::transaction(function () use ($atendimento, $dados, $quem): Atendimento {
            $atendimento->update([
                'profissional_id' => $dados->profissionalId,
                'cliente_id' => $this->garantirCliente->handle($dados->clienteId, $dados->clienteNovo, $dados->clienteNovoTelefone),
                'valor' => $dados->valor,
                'forma_pagamento' => $dados->formaPagamento,
                'caixinha' => $dados->caixinha,
                'observacao' => $dados->observacao,
                'infantil' => $dados->infantil,
                'alterado_por' => $quem->id,
                'alterado_em' => CarbonImmutable::now(),
            ]);

            $atendimento->servicos()->sync($this->congelarPrecos->handle($dados->servicoIds, Dinheiro::centavos($dados->valor)));

            return $atendimento;
        });
    }
}
