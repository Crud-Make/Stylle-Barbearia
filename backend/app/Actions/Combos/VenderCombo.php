<?php

declare(strict_types=1);

namespace App\Actions\Combos;

use App\Actions\Cadastros\GarantirCliente;
use App\Data\Combos\VenderComboData;
use App\Models\Assinatura;
use App\Models\Plano;
use Carbon\CarbonImmutable;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

/**
 * Vende um combo do Clube de Vantagens a um cliente no caixa do dia: a assinatura começa na data do
 * caixa e, sem validade no plano, não tem fim. O valor entra no caixa pela forma escolhida.
 *
 * Idempotente pela chave da tela: a mesma chave devolve o combo já vendido.
 */
final class VenderCombo
{
    public function __construct(private readonly GarantirCliente $garantirCliente) {}

    public function handle(VenderComboData $dados): Assinatura
    {
        $existente = Assinatura::query()->where('chave_idempotencia', $dados->chaveIdempotencia)->first();

        if ($existente !== null) {
            return $existente;
        }

        try {
            return DB::transaction(fn (): Assinatura => $this->vender($dados));
        } catch (UniqueConstraintViolationException $e) {
            return Assinatura::query()->where('chave_idempotencia', $dados->chaveIdempotencia)->first() ?? throw $e;
        }
    }

    private function vender(VenderComboData $dados): Assinatura
    {
        $plano = Plano::query()->findOrFail($dados->planoId);
        $inicio = CarbonImmutable::parse($dados->data);

        return Assinatura::query()->create([
            'chave_idempotencia' => $dados->chaveIdempotencia,
            'plano_id' => $plano->id,
            'cliente_id' => $this->garantirCliente->handle($dados->clienteId, $dados->clienteNovo, $dados->clienteNovoTelefone),
            'vendedor_id' => $dados->vendedorId,
            'inicio' => $inicio->toDateString(),
            'fim' => $plano->validade_dias === null ? null : $inicio->addDays($plano->validade_dias)->toDateString(),
            'valor_pago' => $plano->preco,
            'forma_pagamento' => $dados->formaPagamento,
        ]);
    }
}
