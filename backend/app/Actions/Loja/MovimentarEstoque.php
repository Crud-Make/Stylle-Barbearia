<?php

declare(strict_types=1);

namespace App\Actions\Loja;

use App\Data\Loja\MovimentarEstoqueData;
use App\Models\MovimentoLoja;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Entrada ou saída do estoque de um produto da loja, feita pelo dono, com o produto travado. A
 * primeira entrada começa a contagem (estoque null vira a quantidade). Saída maior que o estoque é
 * recusada, e produto sem contagem não tem de onde sair.
 *
 * Idempotente pela chave da tela: a mesma chave devolve o movimento já registrado.
 */
final class MovimentarEstoque
{
    public function handle(Produto $produto, MovimentarEstoqueData $dados, User $user): MovimentoLoja
    {
        return DB::transaction(function () use ($produto, $dados, $user): MovimentoLoja {
            $travado = Produto::query()->whereKey($produto->id)->lockForUpdate()->firstOrFail();
            $existente = MovimentoLoja::query()->where('chave_idempotencia', $dados->chaveIdempotencia)->first();

            if ($existente !== null) {
                return $existente;
            }

            $novo = ($travado->estoque ?? 0) + $dados->tipo->sinal() * $dados->quantidade;

            if ($novo < 0) {
                throw ValidationException::withMessages([
                    'quantidade' => "Só há {$this->restam($travado)} de {$travado->nome} no estoque.",
                ]);
            }

            $travado->update(['estoque' => $novo]);

            return MovimentoLoja::query()->create([
                'produto_id' => $travado->id,
                'tipo' => $dados->tipo,
                'quantidade' => $dados->quantidade,
                'motivo' => $dados->motivo,
                'registrado_por' => $user->id,
                'chave_idempotencia' => $dados->chaveIdempotencia,
            ]);
        });
    }

    private function restam(Produto $produto): string
    {
        return $produto->estoque === null ? 'nenhuma unidade contada' : (string) $produto->estoque;
    }
}
