<?php

declare(strict_types=1);

namespace App\Queries\Caixa;

use App\Data\Caixa\OpcaoDeBarbeiroData;
use App\Data\Caixa\OpcaoDeClienteData;
use App\Data\Caixa\OpcaoDeServicoData;
use App\Data\Caixa\OpcoesDeAtendimentoData;
use App\Enums\Papel;
use App\Models\Cliente;
use App\Models\Profissional;
use App\Models\Servico;
use App\Queries\Cardapio\CortesParaEscolherQuery;
use App\Support\Dinheiro;
use Illuminate\Database\Eloquent\Builder;

/**
 * Opções do formulário de atendimento do caixa: quem atende (barbeiros ativos e quem mais faz
 * atendimento, como o dono), serviços ativos com preço e os 200 clientes cadastrados mais
 * recentes, em ordem de nome (a busca acontece na tela), e os cortes do cardápio. Quatro consultas,
 * sem gravar nada.
 */
final class OpcoesDeAtendimentoQuery
{
    public const int LIMITE_DE_CLIENTES = 200;

    public function __construct(private readonly CortesParaEscolherQuery $cortes) {}

    public function handle(): OpcoesDeAtendimentoData
    {
        return new OpcoesDeAtendimentoData(
            barbeiros: Profissional::query()
                ->where('ativo', true)
                ->where(fn (Builder $query) => $query->where('papel', Papel::Barbeiro)->orWhere('faz_atendimento', true))
                ->orderBy('nome')
                ->get(['id', 'nome'])
                ->map(fn (Profissional $profissional): OpcaoDeBarbeiroData => new OpcaoDeBarbeiroData($profissional->id, $profissional->nome))
                ->all(),
            servicos: Servico::query()
                ->where('ativo', true)
                ->orderBy('categoria')
                ->orderBy('nome')
                ->get(['id', 'nome', 'categoria', 'preco'])
                ->map(fn (Servico $servico): OpcaoDeServicoData => new OpcaoDeServicoData($servico->id, $servico->nome, $servico->categoria->value, Dinheiro::centavos($servico->preco)))
                ->all(),
            clientes: Cliente::query()
                ->fromSub(Cliente::query()->select(['id', 'nome', 'telefone'])->orderByDesc('criado_em')->limit(self::LIMITE_DE_CLIENTES), 'clientes')
                ->orderBy('nome')
                ->get()
                ->map(fn (Cliente $cliente): OpcaoDeClienteData => new OpcaoDeClienteData($cliente->id, $cliente->nome, $cliente->telefone))
                ->all(),
            cortes: $this->cortes->handle(),
        );
    }
}
