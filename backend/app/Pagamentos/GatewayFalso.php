<?php

declare(strict_types=1);

namespace App\Pagamentos;

use App\Data\Pagamentos\AvisoDePagamentoData;
use App\Data\Pagamentos\CobrancaPixData;
use App\Data\Pagamentos\PedidoDePixData;
use App\Exceptions\GatewayIndisponivel;
use Illuminate\Support\Facades\Cache;

/**
 * Gateway de mentira, para testes e desenvolvimento: gera um Pix que não vale dinheiro e guarda no
 * cache quem "pagou". O aviso que ele entende é {"evento": "pago", "cobranca_id": "falso_..."}.
 */
final class GatewayFalso implements GatewayDePagamento
{
    private const string PREFIXO = 'falso_';

    public function nome(): string
    {
        return 'falso';
    }

    public function gerarPix(PedidoDePixData $pedido): CobrancaPixData
    {
        if (Cache::get('gateway-falso:fora-do-ar') === true) {
            throw new GatewayIndisponivel('Gateway falso fora do ar.');
        }

        return new CobrancaPixData(
            cobrancaId: self::PREFIXO.$pedido->pagamentoId,
            copiaECola: '00020101021226860014br.gov.bcb.pix2564falso/'.$pedido->pagamentoId.'5204000053039865406'.$pedido->valor.'6304FALS',
            qrCode: null,
        );
    }

    public function foiPago(string $cobrancaId): bool
    {
        return Cache::get('gateway-falso:pago:'.$cobrancaId) === true;
    }

    public function lerAviso(array $payload): ?AvisoDePagamentoData
    {
        $evento = $payload['evento'] ?? null;
        $cobrancaId = $payload['cobranca_id'] ?? null;

        if (! is_string($evento) || ! is_string($cobrancaId) || ! str_starts_with($cobrancaId, self::PREFIXO)) {
            return null;
        }

        return new AvisoDePagamentoData($cobrancaId, $evento, dizQuePagou: $evento === 'pago');
    }

    /** Simula o cliente pagando no banco (testes e tela de desenvolvimento). */
    public static function simularPagamento(string $cobrancaId): void
    {
        Cache::forever('gateway-falso:pago:'.$cobrancaId, true);
    }

    /** Simula o gateway fora do ar, ou de volta. */
    public static function simularForaDoAr(bool $foraDoAr = true): void
    {
        Cache::forever('gateway-falso:fora-do-ar', $foraDoAr);
    }
}
