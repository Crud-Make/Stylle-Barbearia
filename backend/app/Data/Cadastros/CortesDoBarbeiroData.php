<?php

declare(strict_types=1);

namespace App\Data\Cadastros;

use Spatie\LaravelData\Data;

/**
 * O mês de um barbeiro ("2026-09"): atendimentos fechados no caixa, clientes diferentes, os sem
 * cadastro, a lista de clientes (de quem mais veio para quem menos veio) e o faturado em serviços
 * (null para quem não pode ver).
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
        public ?int $faturadoCentavos,
    ) {}

    /** O mesmo mês sem o valor em R$, para quem não pode ver o faturamento deste barbeiro. */
    public function semFaturamento(): self
    {
        return new self($this->mes, $this->cortes, $this->semCadastro, $this->clientes, null);
    }
}
