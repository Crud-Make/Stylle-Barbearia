<?php

declare(strict_types=1);

namespace App\Actions\Caixa;

use App\Models\Atendimento;
use Illuminate\Support\Facades\DB;

/**
 * Apaga um atendimento lançado por engano no caixa (a lixeira da canetinha). Os serviços do
 * lançamento saem junto, pela cascata da chave estrangeira. O caixa do dia recalcula sozinho,
 * porque soma os atendimentos que sobraram. Apagar de novo o que já saiu não faz nada.
 */
final class ApagarAtendimento
{
    public function handle(Atendimento $atendimento): void
    {
        DB::transaction(function () use ($atendimento): void {
            $atendimento->servicos()->detach();
            $atendimento->delete();
        });
    }
}
