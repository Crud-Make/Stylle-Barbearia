<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use Spatie\LaravelData\Data;

/**
 * O que o formulário de atendimento oferece: quem atende, serviços ativos e clientes para buscar.
 */
final class OpcoesDeAtendimentoData extends Data
{
    /**
     * @param  array<int, OpcaoDeBarbeiroData>  $barbeiros
     * @param  array<int, OpcaoDeServicoData>  $servicos
     * @param  array<int, OpcaoDeClienteData>  $clientes
     */
    public function __construct(
        public array $barbeiros,
        public array $servicos,
        public array $clientes,
    ) {}
}
