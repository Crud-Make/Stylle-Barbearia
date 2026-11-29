<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use Spatie\LaravelData\Data;

/**
 * Quanto entrou no dia por forma de pagamento (pix, dinheiro, cartão), em centavos.
 */
final class EntradaPorFormaData extends Data
{
    public function __construct(
        public string $forma,
        public int $servicosCentavos,
        public int $caixinhaCentavos,
        public int $vendasCentavos,
        public int $totalCentavos,
        /** Fiados de outros dias pagos hoje nesta forma: entram no total, não no faturamento. */
        public int $fiadosRecebidosCentavos = 0,
        /** Parte das vendas que é bebida do expositor; o resto é produto da loja e combo. */
        public int $bebidasCentavos = 0,
    ) {}
}
