<?php

declare(strict_types=1);

namespace App\Data\Cadastros;

use App\Data\ProfissionalData;
use Spatie\LaravelData\Data;

/**
 * Tudo do mês de um barbeiro, como a tela dele (Barbeiros, também no app instalado) mostra: cortes e
 * faturado, produtos vendidos, próximos horários e cada corte fechado no caixa.
 */
final class MesDoBarbeiroData extends Data
{
    /**
     * @param  array<int, ProdutoVendidoData>  $produtosVendidos
     * @param  array<int, HorarioDoBarbeiroData>  $proximos
     * @param  array<int, CorteFeitoData>  $cortesFeitos
     */
    public function __construct(
        public ProfissionalData $profissional,
        public CortesDoBarbeiroData $cortes,
        public array $produtosVendidos,
        public array $proximos,
        public array $cortesFeitos,
    ) {}

    /** O mesmo mês sem o valor em R$, para quem não pode ver o faturamento deste barbeiro. */
    public function semFaturamento(): self
    {
        return new self($this->profissional, $this->cortes->semFaturamento(), array_map(fn (ProdutoVendidoData $produto): ProdutoVendidoData => $produto->semValor(), $this->produtosVendidos), $this->proximos, $this->cortesFeitos);
    }
}
