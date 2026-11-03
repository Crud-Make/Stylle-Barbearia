<?php

declare(strict_types=1);

namespace App\Data\Pagamentos;

/**
 * Pix gerado pelo gateway: o id da cobrança lá, o copia-e-cola e o QR em base64.
 */
final readonly class CobrancaPixData
{
    public function __construct(
        public string $cobrancaId,
        public string $copiaECola,
        public ?string $qrCode,
    ) {}
}
