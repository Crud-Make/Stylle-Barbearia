<?php

declare(strict_types=1);

namespace App\Actions\Expositor;

use App\Data\Expositor\ReporExpositorData;
use App\Enums\TipoMovimentoExpositor;
use App\Enums\TipoProduto;
use App\Models\MovimentoExpositor;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

/**
 * Reposição do expositor: uma entrada por bebida e o estoque somado, numa transação com as
 * bebidas travadas (sempre na mesma ordem, sem deadlock entre duas reposições).
 *
 * Idempotente: cada item ganha a chave uuid v5 (chave da tela + bebida); item já registrado com
 * essa chave é pulado. Devolve quantas bebidas foram repostas agora.
 */
final class ReporExpositor
{
    public function handle(ReporExpositorData $dados, User $user): int
    {
        return DB::transaction(function () use ($dados, $user): int {
            $produtos = Produto::query()
                ->whereKey(array_keys($dados->quantidades))
                ->where('tipo', TipoProduto::Expositor)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            return $produtos->sum(fn (Produto $produto): int => $this->repor(
                $produto,
                $dados->quantidades[$produto->id],
                Uuid::uuid5($dados->chaveIdempotencia, $produto->id)->toString(),
                $user,
            ));
        });
    }

    private function repor(Produto $produto, int $quantidade, string $chave, User $user): int
    {
        if (MovimentoExpositor::query()->where('chave_idempotencia', $chave)->exists()) {
            return 0;
        }

        MovimentoExpositor::query()->create([
            'produto_id' => $produto->id,
            'tipo' => TipoMovimentoExpositor::Entrada,
            'quantidade' => $quantidade,
            'registrado_por' => $user->id,
            'chave_idempotencia' => $chave,
        ]);

        $produto->increment('estoque', $quantidade);

        return 1;
    }
}
