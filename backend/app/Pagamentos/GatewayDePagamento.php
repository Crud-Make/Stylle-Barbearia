<?php

declare(strict_types=1);

namespace App\Pagamentos;

use App\Data\Pagamentos\AvisoDePagamentoData;
use App\Data\Pagamentos\CobrancaPixData;
use App\Data\Pagamentos\PedidoDePixData;
use App\Exceptions\GatewayIndisponivel;

/**
 * O que o sistema precisa de um gateway de Pix. Trocar de gateway é escrever outra implementação
 * e apontar config('pagamentos.gateway') para ela (AppServiceProvider).
 */
interface GatewayDePagamento
{
    /** Nome usado na URL do webhook e gravado no pagamento. */
    public function nome(): string;

    /**
     * @throws GatewayIndisponivel
     */
    public function gerarPix(PedidoDePixData $pedido): CobrancaPixData;

    /**
     * Pergunta ao gateway se a cobrança foi paga. É a única prova de pagamento aceita.
     *
     * @throws GatewayIndisponivel
     */
    public function foiPago(string $cobrancaId): bool;

    /**
     * Lê o corpo do webhook. Devolve null quando não é um aviso de Pix que interessa.
     *
     * @param  array<array-key, mixed>  $payload
     */
    public function lerAviso(array $payload): ?AvisoDePagamentoData;
}
