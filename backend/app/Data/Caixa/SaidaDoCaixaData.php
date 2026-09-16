<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use App\Enums\CategoriaDespesa;
use App\Enums\FormaPagamento;
use Spatie\LaravelData\Data;

/**
 * Uma saída de dinheiro do caixa do dia, com o valor em centavos.
 */
final class SaidaDoCaixaData extends Data
{
    public function __construct(
        public string $id,
        public string $hora,
        public string $descricao,
        public CategoriaDespesa $categoria,
        public FormaPagamento $forma,
        public int $valorCentavos,
        public ?string $profissional,
    ) {}
}
