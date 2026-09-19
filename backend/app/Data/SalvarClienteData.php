<?php

declare(strict_types=1);

namespace App\Data;

/**
 * Entrada de SalvarCliente, já validada (telefone em E.164, aniversário como "09-22").
 */
final readonly class SalvarClienteData
{
    public function __construct(
        public string $nome,
        public ?string $telefone,
        public ?string $observacao,
        public ?string $aniversario = null,
        public ?int $anoNascimento = null,
        public ?string $cidade = null,
    ) {}
}
