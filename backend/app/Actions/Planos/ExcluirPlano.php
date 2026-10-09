<?php

declare(strict_types=1);

namespace App\Actions\Planos;

use App\Models\Assinatura;
use App\Models\Atendimento;
use App\Models\Caixa;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Exclui um plano lançado por engano (a lixeira da aba Planos, docs/negocio.md, 08/10): o plano, as
 * vindas dele e os atendimentos dessas vindas saem juntos, e os caixas recalculam sozinhos. Como a
 * lixeira do caixa, só enquanto o caixa do dia da venda e o de cada vinda estão abertos: dia já
 * fechado foi contado e não muda. Excluir de novo o que já saiu não faz nada.
 */
final class ExcluirPlano
{
    public function handle(Assinatura $assinatura): void
    {
        DB::transaction(function () use ($assinatura): void {
            $travada = Assinatura::query()->lockForUpdate()->find($assinatura->id);

            if ($travada === null) {
                return;
            }

            $atendimentos = Atendimento::query()
                ->whereIn('id', $travada->usos()->whereNotNull('atendimento_id')->select('atendimento_id'))
                ->get();
            $this->conferirCaixas($travada, array_values($atendimentos->map(fn (Atendimento $a): string => $a->data->toDateString())->all()));

            $travada->delete();

            foreach ($atendimentos as $atendimento) {
                $atendimento->servicos()->detach();
                $atendimento->delete();
            }
        });
    }

    /**
     * @param  list<string>  $diasDasVindas
     */
    private function conferirCaixas(Assinatura $assinatura, array $diasDasVindas): void
    {
        $dias = array_values(array_unique([$assinatura->inicio->toDateString(), ...$diasDasVindas]));
        $abertos = Caixa::query()->whereIn('data', $dias)->whereNull('fechado_em')->count();

        if ($abertos !== count($dias)) {
            throw ValidationException::withMessages([
                'assinatura' => 'Esse plano tem venda ou vinda num caixa já fechado: não dá para excluir.',
            ]);
        }
    }
}
