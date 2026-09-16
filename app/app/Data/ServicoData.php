<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\CategoriaServico;
use App\Models\Servico;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

/**
 * Serviço do catálogo como as telas de cadastro o mostram. O preço vai como texto decimal
 * ("30.00"), sem passar por float.
 */
#[MapName(SnakeCaseMapper::class)]
final class ServicoData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public CategoriaServico $categoria,
        public string $preco,
        public int $duracaoMin,
        public bool $ativo,
    ) {}

    public static function fromModel(Servico $servico): self
    {
        return new self(
            id: $servico->id,
            nome: $servico->nome,
            categoria: $servico->categoria,
            preco: $servico->preco,
            duracaoMin: $servico->duracao_min,
            ativo: $servico->ativo,
        );
    }
}
