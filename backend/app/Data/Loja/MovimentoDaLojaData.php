<?php

declare(strict_types=1);

namespace App\Data\Loja;

use App\Enums\TipoMovimentoLoja;
use Spatie\LaravelData\Data;

/**
 * Um movimento do estoque da loja na lista das últimas movimentações.
 */
final class MovimentoDaLojaData extends Data
{
    public function __construct(
        public string $id,
        public string $quando,
        public string $produto,
        public TipoMovimentoLoja $tipo,
        public int $quantidade,
        public ?string $motivo,
        public ?string $registradoPor,
    ) {}
}
