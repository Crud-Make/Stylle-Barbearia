<?php

declare(strict_types=1);

namespace App\Data\Planos;

use Spatie\LaravelData\Data;

/**
 * Plano (ou combo) ativo de um cliente na tela Planos: o saldo de cada serviço, até quando vale
 * (null = até usar tudo), quem vendeu e a observação.
 */
final class AssinaturaAtivaData extends Data
{
    /**
     * @param  list<SaldoDoServicoData>  $saldos
     */
    public function __construct(
        public string $id,
        public string $clienteId,
        public string $cliente,
        public string $plano,
        public bool $mensal,
        public array $saldos,
        public ?string $validoAte,
        public ?string $vendedorId,
        public ?string $vendedor,
        public ?string $observacao,
    ) {}
}
