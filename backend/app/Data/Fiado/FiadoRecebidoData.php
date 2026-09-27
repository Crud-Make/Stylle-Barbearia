<?php

declare(strict_types=1);

namespace App\Data\Fiado;

use App\Enums\FormaPagamento;
use Spatie\LaravelData\Data;

/**
 * Um fiado pago no mês: quem pagou, quanto, quando e em que forma.
 */
final class FiadoRecebidoData extends Data
{
    public function __construct(
        public string $id,
        public string $cliente,
        public int $valorCentavos,
        public string $recebidoEm,
        public ?FormaPagamento $forma,
    ) {}
}
