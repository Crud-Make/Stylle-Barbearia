<?php

declare(strict_types=1);

namespace App\Data\Pagamentos;

use Carbon\CarbonImmutable;

/**
 * O que o gateway precisa para gerar o Pix de um horário. O id do pagamento vai como referência
 * externa: é por ele que o gateway reconhece um pedido repetido.
 */
final readonly class PedidoDePixData
{
    public function __construct(
        public string $pagamentoId,
        public string $valor,
        public string $descricao,
        public string $clienteNome,
        public string $clienteTelefone,
        public CarbonImmutable $expiraEm,
    ) {}
}
