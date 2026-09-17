<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use App\Data\Cardapio\OpcaoDeCorteData;
use Spatie\LaravelData\Data;

/**
 * O que o formulário de atendimento oferece: quem atende, serviços ativos, clientes para buscar e
 * os cortes do cardápio.
 */
final class OpcoesDeAtendimentoData extends Data
{
    /**
     * @param  array<int, OpcaoDeBarbeiroData>  $barbeiros
     * @param  array<int, OpcaoDeServicoData>  $servicos
     * @param  array<int, OpcaoDeClienteData>  $clientes
     * @param  array<int, OpcaoDeCorteData>  $cortes
     */
    public function __construct(
        public array $barbeiros,
        public array $servicos,
        public array $clientes,
        public array $cortes,
    ) {}
}
