<?php

declare(strict_types=1);

namespace App\Data\Planos;

use Spatie\LaravelData\Data;

/**
 * Um cliente na aba Planos: o plano, os quadradinhos de cada serviço, quantos dias faltam para vencer
 * (null = combo sem validade, vale até usar tudo; 0 = vence hoje) e os serviços que ainda têm saldo.
 */
final class ClienteDoPlanoData extends Data
{
    /**
     * @param  list<LinhaDoPlanoData>  $linhas
     * @param  list<ServicoDoPlanoData>  $servicos
     */
    public function __construct(
        public string $id,
        public string $clienteId,
        public string $cliente,
        public string $plano,
        public bool $mensal,
        public string $inicio,
        public ?string $validoAte,
        public ?int $diasRestantes,
        public ?string $vendedor,
        public array $linhas,
        public array $servicos,
    ) {}
}
