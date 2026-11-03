<?php

declare(strict_types=1);

namespace App\Actions\Pagamentos;

use App\Models\EventoDePagamento;
use App\Models\PagamentoDoLink;
use App\Pagamentos\GatewayDePagamento;

/**
 * Guarda o aviso que chegou pelo webhook, uma vez só por cobrança e evento (o gateway reenvia), e
 * só de cobrança que existe aqui: o webhook é aberto, e aviso inventado não enche a tabela.
 * Devolve a cobrança a conferir quando o aviso diz que pagou; o aviso em si não confirma nada.
 *
 * @phpstan-type Payload array<array-key, mixed>
 */
final class RegistrarAvisoDePagamento
{
    public function __construct(private readonly GatewayDePagamento $gateway) {}

    /**
     * @param  Payload  $payload
     */
    public function handle(array $payload): ?string
    {
        $aviso = $this->gateway->lerAviso($payload);

        if ($aviso === null || ! PagamentoDoLink::query()->where('cobranca_id', $aviso->cobrancaId)->exists()) {
            return null;
        }

        EventoDePagamento::query()->createOrFirst(
            ['gateway' => $this->gateway->nome(), 'cobranca_id' => $aviso->cobrancaId, 'evento' => mb_substr($aviso->evento, 0, 60)],
            ['payload' => $payload],
        );

        return $aviso->dizQuePagou ? $aviso->cobrancaId : null;
    }
}
