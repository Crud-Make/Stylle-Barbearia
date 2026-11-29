<?php

declare(strict_types=1);

namespace App\Data\Cadastros;

use Spatie\LaravelData\Data;

/** Um produto que o barbeiro vendeu no mês: quantas unidades e o total (null para quem não pode ver o faturamento). */
final class ProdutoVendidoData extends Data
{
    public function __construct(
        public string $produto,
        public int $quantidade,
        public ?int $totalCentavos,
    ) {}

    public function semValor(): self
    {
        return new self($this->produto, $this->quantidade, null);
    }
}
