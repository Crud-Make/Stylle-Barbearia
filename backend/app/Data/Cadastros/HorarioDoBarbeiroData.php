<?php

declare(strict_types=1);

namespace App\Data\Cadastros;

use Spatie\LaravelData\Data;

/**
 * Um próximo horário marcado com o barbeiro: dia ("2026-09-22"), hora ("14:00") no fuso da
 * barbearia, cliente e serviços ("Cabelo + Barba").
 */
final class HorarioDoBarbeiroData extends Data
{
    public function __construct(
        public string $id,
        public string $data,
        public string $inicio,
        public ?string $cliente,
        public string $servicos,
    ) {}
}
