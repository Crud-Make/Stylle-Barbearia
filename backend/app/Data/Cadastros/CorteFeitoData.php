<?php

declare(strict_types=1);

namespace App\Data\Cadastros;

use Spatie\LaravelData\Data;

/**
 * Um corte fechado no caixa: dia ("2026-09-18"), hora ("14:00", quando lançada), cliente, serviços
 * ("Cabelo + Barba") e o estilo do cardápio, quando foi escolhido.
 */
final class CorteFeitoData extends Data
{
    public function __construct(
        public string $id,
        public string $data,
        public ?string $hora,
        public ?string $cliente,
        public string $servicos,
        public ?string $corte,
    ) {}
}
