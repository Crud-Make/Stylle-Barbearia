<?php

declare(strict_types=1);

namespace App\Data\Cadastros;

use Closure;
use Spatie\LaravelData\Data;

/**
 * O ranking do mês ("2026-09") em quatro pódios: quem mais atendeu, quem mais vendeu serviço, quem
 * mais vendeu produto e quem mais faturou, cada um do primeiro para o último.
 */
final class RankingDosBarbeirosData extends Data
{
    /**
     * @param  array<int, PosicaoNoRankingData>  $atendimentos
     * @param  array<int, PosicaoNoRankingData>  $servicos
     * @param  array<int, PosicaoNoRankingData>  $produtos
     * @param  array<int, PosicaoNoRankingData>  $faturamento
     */
    public function __construct(
        public string $mes,
        public array $atendimentos,
        public array $servicos,
        public array $produtos,
        public array $faturamento,
    ) {}

    /**
     * O mesmo ranking sem o R$ de quem não pode ser visto; a posição continua a mesma.
     *
     * @param  Closure(string): bool  $podeVer  recebe o id do barbeiro
     */
    public function escondendoFaturamento(Closure $podeVer): self
    {
        return new self($this->mes, $this->atendimentos, $this->servicos, $this->produtos, array_map(
            fn (PosicaoNoRankingData $p): PosicaoNoRankingData => $podeVer($p->id) ? $p : new PosicaoNoRankingData($p->posicao, $p->id, $p->nome, $p->fotoUrl, null),
            $this->faturamento,
        ));
    }
}
