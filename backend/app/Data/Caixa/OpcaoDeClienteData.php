<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use Spatie\LaravelData\Data;

/**
 * Cliente cadastrado, para a busca do formulário de atendimento.
 */
final class OpcaoDeClienteData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public ?string $telefone,
    ) {}
}
