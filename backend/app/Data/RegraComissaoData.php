<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\Periodo;
use App\Models\RegraComissao;
use Spatie\LaravelData\Data;

/**
 * Regra de comissão de serviço: período de apuração e faixas em ordem crescente, a primeira em 0.
 * Serve de entrada (SalvarProfissional) e de prop (ProfissionalData).
 */
final class RegraComissaoData extends Data
{
    /**
     * @param  list<FaixaComissaoData>  $faixas
     */
    public function __construct(
        public Periodo $periodo,
        public array $faixas,
    ) {}

    public static function fromModel(RegraComissao $regra): self
    {
        return new self(
            periodo: $regra->periodo,
            faixas: array_values($regra->faixas->sortBy('a_partir_de')->map(FaixaComissaoData::fromModel(...))->all()),
        );
    }
}
