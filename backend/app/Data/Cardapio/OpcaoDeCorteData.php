<?php

declare(strict_types=1);

namespace App\Data\Cardapio;

use Spatie\LaravelData\Data;

/**
 * Corte do cardápio oferecido nos formulários de marcar horário e de lançar atendimento: escolher
 * o corte já marca o serviço que ele cobra.
 */
final class OpcaoDeCorteData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public string $servicoId,
        public ?string $fotoUrl,
    ) {}
}
