<?php

declare(strict_types=1);

namespace App\Queries\Planos;

use App\Data\Caixa\OpcaoDeClienteData;
use App\Data\Loja\VendedorDaLojaData;
use App\Data\Planos\OpcoesDoPlanoData;
use App\Models\Cliente;
use App\Models\Profissional;

/**
 * Opções do "Alterar" de um plano: todos os clientes por nome (a busca é na tela) e quem pode ter
 * vendido. Duas consultas.
 */
final class OpcoesDoPlanoQuery
{
    public function handle(): OpcoesDoPlanoData
    {
        return new OpcoesDoPlanoData(
            clientes: array_values(Cliente::query()->orderBy('nome')->get(['id', 'nome', 'telefone'])
                ->map(fn (Cliente $c): OpcaoDeClienteData => new OpcaoDeClienteData($c->id, $c->nome, $c->telefone))->all()),
            vendedores: array_values(Profissional::paraVale()->get()
                ->map(fn (Profissional $p): VendedorDaLojaData => new VendedorDaLojaData($p->id, $p->nome))->all()),
        );
    }
}
