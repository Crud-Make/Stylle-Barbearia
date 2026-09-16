<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\Cliente;
use Spatie\LaravelData\Data;

/**
 * Cliente como as telas de cadastro o mostram; o telefone vai em E.164.
 */
final class ClienteData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public ?string $telefone,
        public ?string $observacao,
    ) {}

    public static function fromModel(Cliente $cliente): self
    {
        return new self(
            id: $cliente->id,
            nome: $cliente->nome,
            telefone: $cliente->telefone,
            observacao: $cliente->observacao,
        );
    }
}
