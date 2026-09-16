<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\RegraComissaoFaixa;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

/**
 * Faixa de comissão: o percentual vale a partir de um total de atendimentos no período.
 */
#[MapName(SnakeCaseMapper::class)]
final class FaixaComissaoData extends Data
{
    public function __construct(
        public int $aPartirDe,
        public string $percentual,
    ) {}

    public static function fromModel(RegraComissaoFaixa $faixa): self
    {
        return new self(aPartirDe: $faixa->a_partir_de, percentual: $faixa->percentual);
    }
}
