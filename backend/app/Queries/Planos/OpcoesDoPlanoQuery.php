<?php

declare(strict_types=1);

namespace App\Queries\Planos;

use App\Data\Caixa\OpcaoDeBarbeiroData;
use App\Data\Caixa\OpcaoDeClienteData;
use App\Data\Loja\VendedorDaLojaData;
use App\Data\Planos\OpcoesDoPlanoData;
use App\Enums\Papel;
use App\Models\Cliente;
use App\Models\Profissional;
use Illuminate\Database\Eloquent\Builder;

/**
 * Opções do "Alterar" de um plano e da aba Planos: todos os clientes por nome (a busca é na tela),
 * quem pode ter vendido e quem atende (barbeiro ou dono que corta, como no lançamento do caixa).
 * Três consultas.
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
            barbeiros: array_values(Profissional::query()
                ->where('ativo', true)
                ->where(fn (Builder $query) => $query->where('papel', Papel::Barbeiro)->orWhere('faz_atendimento', true))
                ->orderBy('nome')
                ->get(['id', 'nome'])
                ->map(fn (Profissional $p): OpcaoDeBarbeiroData => new OpcaoDeBarbeiroData($p->id, $p->nome))->all()),
        );
    }
}
