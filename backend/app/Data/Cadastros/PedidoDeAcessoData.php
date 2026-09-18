<?php

declare(strict_types=1);

namespace App\Data\Cadastros;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

/**
 * Conta esperando liberação, com o profissional sem conta de nome parecido (null se nenhum), que a
 * tela já deixa marcado.
 */
#[MapName(SnakeCaseMapper::class)]
final class PedidoDeAcessoData extends Data
{
    public function __construct(
        public int $id,
        public string $nome,
        public string $email,
        public string $criadoEm,
        public ?string $sugestaoId,
    ) {}
}
