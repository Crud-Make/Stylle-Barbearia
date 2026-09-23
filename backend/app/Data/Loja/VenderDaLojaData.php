<?php

declare(strict_types=1);

namespace App\Data\Loja;

use App\Enums\FormaPagamento;

/**
 * Entrada de VenderDaLoja, já validada: o carrinho inteiro, de um vendedor e uma forma de
 * pagamento. carrinhoId é a chave gerada na tela (idempotência); data é o dia do caixa (sem ela,
 * hoje). clienteNovoTelefone é o WhatsApp do cliente novo, em E.164, se veio.
 */
final readonly class VenderDaLojaData
{
    /**
     * @param  list<ItemDoCarrinhoData>  $itens
     */
    public function __construct(
        public string $carrinhoId,
        public string $vendedorId,
        public FormaPagamento $formaPagamento,
        public array $itens,
        public ?string $clienteId,
        public ?string $clienteNovo,
        public ?string $data = null,
        public ?string $clienteNovoTelefone = null,
    ) {}
}
