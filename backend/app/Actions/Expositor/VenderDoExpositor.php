<?php

declare(strict_types=1);

namespace App\Actions\Expositor;

use App\Data\Expositor\VenderDoExpositorData;
use App\Enums\TipoMovimentoExpositor;
use App\Enums\TipoProduto;
use App\Models\MovimentoExpositor;
use App\Models\Produto;
use App\Models\User;
use App\Models\Venda;
use App\Support\Dinheiro;
use App\Support\Hoje;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Vende bebidas do expositor no caixa de hoje: registra a venda (sem vendedor nem comissão), o
 * movimento de saída e baixa o estoque, tudo numa transação com a bebida travada. Recusa quando
 * não há unidades suficientes.
 *
 * Idempotente pela chave gerada na tela: a mesma chave devolve a venda já registrada.
 */
final class VenderDoExpositor
{
    public function handle(VenderDoExpositorData $dados, User $user): Venda
    {
        try {
            return DB::transaction(fn (): Venda => $this->vender($dados, $user));
        } catch (UniqueConstraintViolationException $e) {
            return $this->vendaDaChave($dados->chaveIdempotencia) ?? throw $e;
        }
    }

    private function vender(VenderDoExpositorData $dados, User $user): Venda
    {
        $produto = Produto::query()->whereKey($dados->produtoId)->where('tipo', TipoProduto::Expositor)->lockForUpdate()->firstOrFail();
        $existente = $this->vendaDaChave($dados->chaveIdempotencia);

        if ($existente !== null) {
            return $existente;
        }

        $estoque = $produto->estoque ?? 0;

        if ($estoque < $dados->quantidade) {
            throw ValidationException::withMessages([
                'quantidade' => "Sem estoque suficiente de {$produto->nome} (restam {$estoque}).",
            ]);
        }

        $venda = Venda::query()->create([
            'produto_id' => $produto->id,
            'vendedor_id' => null,
            'cliente_id' => null,
            'data' => Hoje::data()->toDateString(),
            'quantidade' => $dados->quantidade,
            'valor_total' => number_format(Dinheiro::centavos($produto->preco) * $dados->quantidade / 100, 2, '.', ''),
            'comissao_valor' => '0.00',
            'forma_pagamento' => $dados->formaPagamento,
        ]);

        MovimentoExpositor::query()->create([
            'produto_id' => $produto->id,
            'tipo' => TipoMovimentoExpositor::Saida,
            'quantidade' => $dados->quantidade,
            'venda_id' => $venda->id,
            'registrado_por' => $user->id,
            'chave_idempotencia' => $dados->chaveIdempotencia,
        ]);

        $produto->decrement('estoque', $dados->quantidade);

        return $venda;
    }

    private function vendaDaChave(string $chave): ?Venda
    {
        return MovimentoExpositor::query()->where('chave_idempotencia', $chave)->first()?->venda;
    }
}
