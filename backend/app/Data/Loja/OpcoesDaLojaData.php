<?php

declare(strict_types=1);

namespace App\Data\Loja;

use Spatie\LaravelData\Data;

/**
 * O que o "Vender produto" do caixa oferece: produtos ativos da loja e a equipe ativa.
 */
final class OpcoesDaLojaData extends Data
{
    /**
     * @param  list<ProdutoDaLojaData>  $produtos
     * @param  list<VendedorDaLojaData>  $vendedores
     */
    public function __construct(
        public array $produtos,
        public array $vendedores,
    ) {}
}
