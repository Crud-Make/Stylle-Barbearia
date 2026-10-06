<?php

declare(strict_types=1);

namespace App\Data\Planos;

use Spatie\LaravelData\Data;

/**
 * Saldo de um serviço do plano: quantos restam de quantos. No combo, o saldo é um só e o serviço
 * vem como "Cabelo ou Barba", sem id.
 */
final class SaldoDoServicoData extends Data
{
    public function __construct(
        public ?string $servicoId,
        public string $servico,
        public int $restam,
        public int $total,
    ) {}
}
