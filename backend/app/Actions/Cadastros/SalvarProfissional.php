<?php

declare(strict_types=1);

namespace App\Actions\Cadastros;

use App\Actions\Fotos\GuardarFoto;
use App\Data\RegraComissaoData;
use App\Data\SalvarProfissionalData;
use App\Models\Profissional;
use App\Models\RegraComissao;
use App\Models\RegraComissaoFaixa;
use App\Support\Fotos;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Cadastra ou altera um integrante da equipe junto com a regra de comissão de serviço e a foto.
 *
 * A regra salva substitui a anterior por inteiro (período e faixas). Mudar a regra não mexe no
 * que já foi lançado: a comissão fica congelada no lançamento. Profissional não é apagado; sai
 * da equipe com ativo = false.
 *
 * A foto nova é gravada antes da transação (se o disco falhar, nada é salvo) e apagada se a
 * transação falhar. A foto antiga só sai do disco depois que o cadastro foi salvo sem ela.
 */
final class SalvarProfissional
{
    public function __construct(private readonly GuardarFoto $guardarFoto) {}

    public function handle(SalvarProfissionalData $dados, ?Profissional $profissional = null): Profissional
    {
        $profissional ??= new Profissional;
        $fotoAntiga = $profissional->foto_path;
        $foto = $dados->foto === null ? ($dados->removerFoto ? null : $fotoAntiga) : $this->guardarFoto->handle($dados->foto, Fotos::EQUIPE);

        try {
            DB::transaction(fn () => $this->salvar($dados, $profissional, $foto));
        } catch (Throwable $erro) {
            $this->apagarSeTrocou($foto, $fotoAntiga);

            throw $erro;
        }

        $this->apagarSeTrocou($fotoAntiga, $foto);

        return $profissional;
    }

    private function salvar(SalvarProfissionalData $dados, Profissional $profissional, ?string $foto): void
    {
        $profissional->fill([
            'nome' => $dados->nome,
            'papel' => $dados->papel,
            'nivel' => $dados->nivel,
            'faz_atendimento' => $dados->fazAtendimento,
            'ativo' => $dados->ativo,
            'foto_path' => $foto,
            'salario_fixo' => $dados->salarioFixo,
        ])->save();

        // As faixas caem junto por cascade na chave estrangeira.
        RegraComissao::query()->where('profissional_id', $profissional->id)->delete();

        if ($dados->comissao !== null) {
            $this->criarRegra($profissional, $dados->comissao);
        }
    }

    /**
     * Apaga do disco o arquivo que deixou de ser usado (quando é outro que o mantido).
     */
    private function apagarSeTrocou(?string $descartada, ?string $mantida): void
    {
        if ($descartada !== null && $descartada !== $mantida) {
            Fotos::disco()->delete($descartada);
        }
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
