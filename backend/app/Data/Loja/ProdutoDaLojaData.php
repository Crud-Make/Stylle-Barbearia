<?php

declare(strict_types=1);

namespace App\Data\Loja;

use Spatie\LaravelData\Data;

/**
 * Produto da loja como a tela da loja e o formulário o mostram, com o que vendeu no mês corrente.
 * Valores em centavos; comissão em percentual ("33.33") ou null sem comissão; estoque null é
 * "sem contagem" (ainda não teve entrada).
 */
final class ProdutoDaLojaData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public int $precoCentavos,
        public ?string $comissaoPercentual,
        public bool $ativo,
        public int $vendidosNoMes = 0,
        public int $vendidoNoMesCentavos = 0,
        public ?int $estoque = null,
        public int $estoqueMinimo = 3,
    ) {}
}
