<?php

declare(strict_types=1);

namespace App\Data\Combos;

use App\Enums\FormaPagamento;

/**
 * Entrada de VenderCombo, já validada. A chave vem da tela; data é o dia do caixa;
 * clienteNovoTelefone é o WhatsApp do cliente novo, em E.164, se veio.
 */
final readonly class VenderComboData
{
    public function __construct(
        public string $chaveIdempotencia,
        public string $planoId,
        public ?string $clienteId,
        public ?string $clienteNovo,
        public string $vendedorId,
        public FormaPagamento $formaPagamento,
        public string $data,
        public ?string $clienteNovoTelefone = null,
    ) {}
}
