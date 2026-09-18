<?php

declare(strict_types=1);

namespace App\Data\Cadastros;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

/**
 * Bloco de pedidos de acesso da tela Equipe (só o dono recebe).
 */
#[MapName(SnakeCaseMapper::class)]
final class PedidosDeAcessoData extends Data
{
    /**
     * @param  list<PedidoDeAcessoData>  $pedidos
     * @param  list<ProfissionalSemContaData>  $semConta
     */
    public function __construct(
        public array $pedidos,
        public array $semConta,
    ) {}
}
