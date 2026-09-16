<?php

declare(strict_types=1);

namespace App\Actions\Cadastros;

use App\Data\RegraComissaoData;
use App\Data\SalvarProfissionalData;
use App\Models\Profissional;
use App\Models\RegraComissao;
use App\Models\RegraComissaoFaixa;
use Illuminate\Support\Facades\DB;

/**
 * Cadastra ou altera um integrante da equipe junto com a regra de comissão de serviço.
 *
 * A regra salva substitui a anterior por inteiro (período e faixas). Mudar a regra não mexe no
 * que já foi lançado: a comissão fica congelada no lançamento. Profissional não é apagado; sai
 * da equipe com ativo = false.
 */
final class SalvarProfissional
{
    public function handle(SalvarProfissionalData $dados, ?Profissional $profissional = null): Profissional
    {
        $profissional ??= new Profissional;

        DB::transaction(function () use ($dados, $profissional): void {
            $profissional->fill([
                'nome' => $dados->nome,
                'papel' => $dados->papel,
                'nivel' => $dados->nivel,
                'faz_atendimento' => $dados->fazAtendimento,
                'ativo' => $dados->ativo,
            ])->save();

            // As faixas caem junto por cascade na chave estrangeira.
            RegraComissao::query()->where('profissional_id', $profissional->id)->delete();

            if ($dados->comissao !== null) {
                $this->criarRegra($profissional, $dados->comissao);
            }
        });

        return $profissional;
    }

    private function criarRegra(Profissional $profissional, RegraComissaoData $comissao): void
    {
        RegraComissao::query()->create([
            'profissional_id' => $profissional->id,
            'periodo' => $comissao->periodo,
        ]);

        foreach ($comissao->faixas as $faixa) {
            RegraComissaoFaixa::query()->create([
                'profissional_id' => $profissional->id,
                'a_partir_de' => $faixa->aPartirDe,
                'percentual' => $faixa->percentual,
            ]);
        }
    }
}
