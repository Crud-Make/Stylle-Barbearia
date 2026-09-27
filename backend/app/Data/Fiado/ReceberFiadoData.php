<?php

declare(strict_types=1);

namespace App\Data\Fiado;

use App\Enums\FormaPagamento;
use Spatie\LaravelData\Data;

/**
 * Entrada do "Recebi": como o cliente pagou o fiado (Pix, Dinheiro ou Cartão).
 */
final class ReceberFiadoData extends Data
{
    public function __construct(
        public FormaPagamento $forma,
    ) {}
}
