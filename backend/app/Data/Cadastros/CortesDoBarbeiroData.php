<?php

declare(strict_types=1);

namespace App\Data\Cadastros;

use Spatie\LaravelData\Data;

/**
 * O mês de um barbeiro ("2026-09"): atendimentos fechados no caixa, clientes diferentes, os sem
 * cadastro e a lista de clientes, de quem mais veio para quem menos veio.
 */
final class CortesDoBarbeiroData extends Data
{
    /**
     * @param  array<int, ClienteDoBarbeiroData>  $clientes
     */
    public function __construct(
        public string $mes,
        public int $cortes,
        public int $semCadastro,
        public array $clientes,
    ) {}
}
