<?php

declare(strict_types=1);

namespace App\Actions\Caixa;

use App\Actions\Cadastros\GarantirCliente;
use App\Data\Caixa\RegistrarAtendimentoData;
use App\Models\Atendimento;
use App\Support\Dinheiro;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

/**
 * Lança um atendimento no caixa de hoje com os serviços feitos. O preço de cada serviço fica
 * congelado no lançamento (CongelarPrecosDosServicos). Nome de cliente sem cadastro vira cadastro
 * novo (GarantirCliente).
 *
 * Idempotente pela chave gerada na tela: a mesma chave devolve o atendimento já lançado.
 */
final class RegistrarAtendimento
{
    public function __construct(
        private readonly CongelarPrecosDosServicos $congelarPrecos,
        private readonly GarantirCliente $garantirCliente,
    ) {}

    public function handle(RegistrarAtendimentoData $dados): Atendimento
    {
        $existente = Atendimento::query()->where('chave_idempotencia', $dados->chaveIdempotencia)->first();

        if ($existente !== null) {
            return $existente;
        }

        try {
            return DB::transaction(fn (): Atendimento => $this->lancar($dados));
        } catch (UniqueConstraintViolationException $e) {
            return Atendimento::query()->where('chave_idempotencia', $dados->chaveIdempotencia)->first() ?? throw $e;
        }
    }

    private function lancar(RegistrarAtendimentoData $dados): Atendimento
    {
        $atendimento = Atendimento::query()->create([
            'chave_idempotencia' => $dados->chaveIdempotencia,
            'profissional_id' => $dados->profissionalId,
            'cliente_id' => $this->garantirCliente->handle($dados->clienteId, $dados->clienteNovo),
            'data' => Hoje::data()->toDateString(),
            'hora' => CarbonImmutable::now(Hoje::FUSO)->format('H:i:s'),
            'valor' => $dados->valor,
            'forma_pagamento' => $dados->formaPagamento,
            'caixinha' => $dados->caixinha,
            'observacao' => $dados->observacao,
            'estilo_de_corte_id' => $dados->estiloDeCorteId,
        ]);

        $atendimento->servicos()->attach($this->congelarPrecos->handle($dados->servicoIds, Dinheiro::centavos($dados->valor)));

        return $atendimento;
    }
}
