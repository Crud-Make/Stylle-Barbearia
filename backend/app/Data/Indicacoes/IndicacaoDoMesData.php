<?php

declare(strict_types=1);

namespace App\Data\Indicacoes;

use Spatie\LaravelData\Data;

/**
 * Uma indicação registrada no mês: quem indicou, quem foi indicado e o dia ("2026-09-25").
 */
final class IndicacaoDoMesData extends Data
{
    public function __construct(
        public string $id,
        public string $clienteNome,
        public string $indicadoNome,
        public string $data,
    ) {}
}
