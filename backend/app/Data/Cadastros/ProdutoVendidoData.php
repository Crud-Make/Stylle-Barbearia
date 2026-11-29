<?php

declare(strict_types=1);

namespace App\Data\Cadastros;

use Spatie\LaravelData\Data;

/**
 * Um produto que o barbeiro vendeu no mês: quantas unidades, o total (null para quem não pode ver o
 * faturamento) e cada venda, da mais recente à mais antiga.
 */
final class ProdutoVendidoData extends Data
{
    /**
     * @param  array<int, VendaDoBarbeiroData>  $vendas
     */
    public function __construct(
        public string $produto,
        public int $quantidade,
        public ?int $totalCentavos,
        public array $vendas,
    ) {}

    public function semValor(): self
    {
        return new self($this->produto, $this->quantidade, null, array_map(
            fn (VendaDoBarbeiroData $venda): VendaDoBarbeiroData => $venda->semValor(),
            $this->vendas,
        ));
    }
}
