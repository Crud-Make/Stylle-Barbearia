<?php

declare(strict_types=1);

namespace App\Data\Pagamentos;

/**
 * Aviso que chegou do gateway, já lido: de qual cobrança, qual evento e se o evento diz "pago".
 * Não prova nada sozinho (o webhook não é assinado): quem confirma é a consulta ao gateway.
 */
final readonly class AvisoDePagamentoData
{
    public function __construct(
        public string $cobrancaId,
        public string $evento,
        public bool $dizQuePagou,
    ) {}
}
