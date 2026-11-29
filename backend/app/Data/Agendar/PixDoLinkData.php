<?php

declare(strict_types=1);

namespace App\Data\Agendar;

use App\Enums\StatusPagamento;
use Spatie\LaravelData\Data;

/**
 * O Pix que o cliente paga pelo link, como a tela "Pague com Pix" mostra e consulta de 3 em 3
 * segundos. Sem copia-e-cola, o Pix ainda está sendo gerado. expiraEm em ISO 8601.
 */
final class PixDoLinkData extends Data
{
    public function __construct(
        public string $id,
        public StatusPagamento $status,
        public string $valor,
        public ?string $copiaECola,
        public ?string $qrCode,
        public string $expiraEm,
        public AgendamentoConfirmadoData $horario,
    ) {}
}
