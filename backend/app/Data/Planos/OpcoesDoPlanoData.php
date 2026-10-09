<?php

declare(strict_types=1);

namespace App\Data\Planos;

use App\Data\Caixa\OpcaoDeBarbeiroData;
use App\Data\Caixa\OpcaoDeClienteData;
use App\Data\Loja\VendedorDaLojaData;
use Spatie\LaravelData\Data;

/**
 * Opções do "Alterar" de um plano (para quem passar o plano e quem vendeu) e, na aba Planos, quem
 * atendeu a vinda marcada pelos botões "+ Cabelo" e "+ Barba".
 */
final class OpcoesDoPlanoData extends Data
{
    /**
     * @param  list<OpcaoDeClienteData>  $clientes
     * @param  list<VendedorDaLojaData>  $vendedores
     * @param  list<OpcaoDeBarbeiroData>  $barbeiros
     */
    public function __construct(
        public array $clientes,
        public array $vendedores,
        public array $barbeiros,
    ) {}
}
