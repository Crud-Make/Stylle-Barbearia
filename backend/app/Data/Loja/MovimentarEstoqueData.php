<?php

declare(strict_types=1);

namespace App\Data\Loja;

use App\Enums\TipoMovimentoLoja;

/**
 * Entrada de MovimentarEstoque, já validada: entrada (chegou mercadoria) ou saída sem venda (perda,
 * uso no salão), com o motivo. A chave vem da tela (idempotência).
 */
final readonly class MovimentarEstoqueData
{
    public function __construct(
        public TipoMovimentoLoja $tipo,
        public int $quantidade,
        public ?string $motivo,
        public string $chaveIdempotencia,
    ) {}
}
