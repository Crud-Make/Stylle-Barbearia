<?php

declare(strict_types=1);

namespace App\Data\Planos;

use Spatie\LaravelData\Data;

/**
 * Serviço que o plano cobre e quantos usos ainda restam dele (no combo, o saldo único): é o que vira
 * os botões "+ Cabelo" e "+ Barba".
 */
final class ServicoDoPlanoData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public int $restam,
    ) {}
}
