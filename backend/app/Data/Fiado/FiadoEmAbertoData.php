<?php

declare(strict_types=1);

namespace App\Data\Fiado;

use Spatie\LaravelData\Data;

/**
 * Um fiado ainda não pago, na lista da tela: quem deve, quanto, desde quando e há quantos dias.
 */
final class FiadoEmAbertoData extends Data
{
    public function __construct(
        public string $id,
        public string $cliente,
        public ?string $telefone,
        public int $valorCentavos,
        public string $data,
        public int $diasEmAberto,
        public ?string $descricao,
    ) {}
}
