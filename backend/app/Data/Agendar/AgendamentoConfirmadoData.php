<?php

declare(strict_types=1);

namespace App\Data\Agendar;

use Spatie\LaravelData\Data;

/**
 * Resumo mostrado ao cliente depois de marcar pelo link. Data em AAAA-MM-DD e hora em HH:MM.
 */
final class AgendamentoConfirmadoData extends Data
{
    public function __construct(
        public string $cliente,
        public string $barbeiro,
        public string $data,
        public string $hora,
        public string $servicos,
    ) {}
}
