<?php

declare(strict_types=1);

namespace App\Actions\Expositor;

use App\Data\Expositor\AjustarExpositorData;
use App\Enums\TipoMovimentoExpositor;
use App\Models\MovimentoExpositor;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Acerto de contagem feito pelo dono: o estoque passa a ser o que foi contado na geladeira e a
 * diferença fica registrada com o motivo. Contagem igual ao sistema não registra nada.
 *
 * Idempotente por natureza: repetir a mesma contagem dá diferença zero.
 */
final class AjustarExpositor
{
    public function handle(Produto $produto, AjustarExpositorData $dados, User $user): ?MovimentoExpositor
    {
        return DB::transaction(function () use ($produto, $dados, $user): ?MovimentoExpositor {
            $travado = Produto::query()->whereKey($produto->id)->lockForUpdate()->firstOrFail();
            $diferenca = $dados->estoqueContado - ($travado->estoque ?? 0);

            if ($diferenca === 0) {
                return null;
            }

            $travado->update(['estoque' => $dados->estoqueContado]);

            return MovimentoExpositor::query()->create([
                'produto_id' => $travado->id,
                'tipo' => TipoMovimentoExpositor::Ajuste,
                'quantidade' => $diferenca,
                'motivo' => $dados->motivo,
                'registrado_por' => $user->id,
            ]);
        });
    }
}
