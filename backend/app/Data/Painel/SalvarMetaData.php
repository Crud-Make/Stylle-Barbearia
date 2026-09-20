<?php

declare(strict_types=1);

namespace App\Data\Painel;

use App\Enums\Periodo;
use Spatie\LaravelData\Data;

/**
 * Meta que o dono acabou de digitar no painel. Sem profissional, é a meta da barbearia inteira.
 */
final class SalvarMetaData extends Data
{
    public function __construct(
        public ?string $profissionalId,
        public Periodo $periodo,
        public int $atendimentos,
    ) {}
}
