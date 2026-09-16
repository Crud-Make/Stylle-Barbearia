<?php

declare(strict_types=1);

namespace App\Data\Expositor;

use App\Enums\TipoMovimentoExpositor;
use Spatie\LaravelData\Data;

/**
 * Linha das últimas movimentações: quando ("16/09 14:30"), bebida, tipo, quantidade com sinal
 * (saída negativa) e quem registrou (null na carga inicial).
 */
final class MovimentoDoExpositorData extends Data
{
    public function __construct(
        public string $id,
        public string $quando,
        public string $bebida,
        public TipoMovimentoExpositor $tipo,
        public int $quantidade,
        public ?string $quem,
    ) {}
}
