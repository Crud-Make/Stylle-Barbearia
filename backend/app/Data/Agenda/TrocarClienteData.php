<?php

declare(strict_types=1);

namespace App\Data\Agenda;

use App\Data\SalvarClienteData;

/**
 * Entrada de TrocarClienteDoHorario, já validada: um cliente cadastrado ou um novo, cadastrado junto.
 */
final readonly class TrocarClienteData
{
    public function __construct(
        public ?string $clienteId,
        public ?SalvarClienteData $clienteNovo,
    ) {}
}
