<?php

declare(strict_types=1);

namespace App\Actions\Cardapio;

use App\Actions\Fotos\GuardarFoto;
use App\Data\Cardapio\SalvarEstiloDeCorteData;
use App\Models\EstiloDeCorte;
use App\Support\Fotos;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Cadastra ou altera um estilo do cardápio de cortes com a foto. Estilo não é apagado: sai da
 * vitrine com ativo = false, para não perder o corte escolhido nos horários antigos.
 *
 * Como na foto da equipe: a foto nova é gravada antes de salvar (se o disco falhar, nada é salvo)
 * e apagada se salvar falhar; a antiga só sai do disco depois que o estilo foi salvo sem ela.
 */
final class SalvarEstiloDeCorte
{
    public function __construct(private readonly GuardarFoto $guardarFoto) {}

    public function handle(SalvarEstiloDeCorteData $dados, ?EstiloDeCorte $estilo = null): EstiloDeCorte
    {
        $estilo ??= new EstiloDeCorte;
        $fotoAntiga = $estilo->foto_path;
        $foto = $dados->foto === null ? ($dados->removerFoto ? null : $fotoAntiga) : $this->guardarFoto->handle($dados->foto, Fotos::CARDAPIO);

        try {
            DB::transaction(fn () => $estilo->fill([
                'nome' => $dados->nome,
                'descricao' => $dados->descricao,
                'categoria' => $dados->categoria,
                'servico_id' => $dados->servicoId,
                'foto_path' => $foto,
                'ativo' => $dados->ativo,
            ])->save());
        } catch (Throwable $erro) {
            self::apagarSeTrocou($foto, $fotoAntiga);

            throw $erro;
        }

        self::apagarSeTrocou($fotoAntiga, $foto);

        return $estilo;
    }

    /** Apaga do disco o arquivo que deixou de ser usado (quando é outro que o mantido). */
    private static function apagarSeTrocou(?string $descartada, ?string $mantida): void
    {
        if ($descartada !== null && $descartada !== $mantida) {
            Fotos::disco()->delete($descartada);
        }
    }
}
