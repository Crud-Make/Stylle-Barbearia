<?php

declare(strict_types=1);

namespace App\Data\Planos;

use App\Data\Caixa\OpcaoDeClienteData;
use App\Data\Loja\VendedorDaLojaData;
use Spatie\LaravelData\Data;

/**
 * Opções do "Alterar" de um plano: para quem passar o plano e quem vendeu.
 */
final class OpcoesDoPlanoData extends Data
{
    /**
     * @param  list<OpcaoDeClienteData>  $clientes
     * @param  list<VendedorDaLojaData>  $vendedores
     */
    public function __construct(
        public array $clientes,
        public array $vendedores,
    ) {}
}
