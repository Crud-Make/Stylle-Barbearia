<?php

declare(strict_types=1);

namespace App\Data\Cadastros;

use Spatie\LaravelData\Data;

/** Uma venda de um produto pelo barbeiro: dia ("2026-09-12"), cliente (null sem cadastro), unidades e total (null para quem não pode ver o faturamento). */
final class VendaDoBarbeiroData extends Data
{
    public function __construct(
        public string $data,
        public ?string $cliente,
        public int $quantidade,
        public ?int $totalCentavos,
    ) {}

    public function semValor(): self
    {
        return new self($this->data, $this->cliente, $this->quantidade, null);
    }
}
