<?php

declare(strict_types=1);

namespace App\Queries\Painel;

use App\Data\Painel\AtendimentoDoDiaData;
use App\Data\Painel\CartaoDoBarbeiroData;
use App\Data\Painel\FiltroDoPainelData;
use App\Data\Painel\IndicadoresDaBarbeariaData;
use App\Data\Painel\ProgressoDaMetaData;
use App\Data\Painel\ResumoDoDiaData;
use App\Enums\Papel;
use App\Enums\TipoProduto;
use App\Models\Atendimento;
use App\Models\Meta;
use App\Models\Profissional;
use App\Models\Venda;
use App\Support\CacheComLock;
use App\Support\Coluna;
use App\Support\Dinheiro;
use App\Support\Fotos;
use App\Support\PainelEmCache;
use App\Support\PeriodoDaMeta;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use stdClass;

/**
 * Painel do dia: totais da barbearia, cartão de cada barbeiro com o progresso da meta e a lista
 * dos atendimentos fechados no dia. Só leitura, quatro consultas, resultado em cache por 30 s.
 *
 * Índices usados: atendimentos_data_idx (faixa do período), vendas_data_idx (dia),
 * profissionais por papel/ativo e metas por profissional.
 *
 * @phpstan-type Linha array{profissional_id: string, data: string, hora: ?string, valor: string, caixinha: string, forma_pagamento: ?string, cliente_nome: ?string, profissional_nome: string}
 * @phpstan-type Barbeiro array{id: string, nome: string, foto_path: ?string, dias: non-empty-list<int>}
 */
final class ResumoDoDiaQuery
{
    private const int SEGUNDOS_EM_CACHE = 30;

    public function handle(FiltroDoPainelData $filtro): ResumoDoDiaData
    {
        $dia = $filtro->data->startOfDay();
        $chave = PainelEmCache::chave($dia->toDateString(), $filtro->profissionalId);

        $resumo = CacheComLock::lembrar($chave, self::SEGUNDOS_EM_CACHE, fn (): ResumoDoDiaData => $this->montar($dia, $filtro->profissionalId));

        return $resumo instanceof ResumoDoDiaData ? $resumo : $this->montar($dia, $filtro->profissionalId);
    }

    private function montar(CarbonImmutable $dia, ?string $profissionalId): ResumoDoDiaData
    {
        $metas = Meta::query()->get()->groupBy(fn (Meta $meta): string => $meta->profissional_id ?? 'barbearia');
        $barbeiros = $this->barbeiros($profissionalId);
        $doPeriodo = $this->atendimentosDesde(min($dia->startOfMonth(), $dia->startOfWeek(CarbonImmutable::MONDAY)), $dia);
        $vendas = Venda::query()->join('produtos', 'produtos.id', '=', 'vendas.produto_id')->where('vendas.data', $dia->toDateString())
            ->get(['vendas.vendedor_id', 'vendas.quantidade', 'vendas.valor_total', 'produtos.tipo as produto_tipo']);
        $doDia = $doPeriodo->where('data', $dia->toDateString());

        return new ResumoDoDiaData(
            data: $dia->toDateString(),
            barbearia: $this->barbearia($dia, $doDia, $doPeriodo, $vendas, $metas->get('barbearia')?->first()),
            barbeiros: $barbeiros
                ->map(fn (array $barbeiro): CartaoDoBarbeiroData => $this->cartao($barbeiro, $dia, $doPeriodo, $vendas, $metas->get($barbeiro['id'])?->first()))
                ->values()
                ->all(),
            atendimentos: $doDia
                ->when($profissionalId !== null, fn (Collection $lista): Collection => $lista->where('profissional_id', $profissionalId))
                ->map(fn (array $linha): AtendimentoDoDiaData => new AtendimentoDoDiaData(
                    hora: $linha['hora'] === null ? null : substr($linha['hora'], 0, 5),
                    cliente: $linha['cliente_nome'] ?? 'Sem cadastro',
                    barbeiro: $linha['profissional_nome'],
                    valorCentavos: Dinheiro::centavos($linha['valor']),
                    formaPagamento: $linha['forma_pagamento'],
                ))
                ->values()
                ->all(),
        );
    }

    /**
     * Quem atende (barbeiro ou faz_atendimento, como o dono), ativo, em ordem alfabética, cada um com os
     * dias da semana em que trabalha.
     *
     * @return Collection<int, Barbeiro>
     */
    private function barbeiros(?string $profissionalId): Collection
    {
        return Profissional::query()
            ->toBase()
            ->select(['id', 'nome', 'foto_path'])
            ->selectRaw("(select string_agg(dia_semana::text, ',') from horarios_trabalho h where h.profissional_id = profissionais.id) as dias")
            ->where(fn ($query) => $query->where('papel', Papel::Barbeiro->value)->orWhere('faz_atendimento', true))
            ->where('ativo', true)
            ->when($profissionalId !== null, fn ($query) => $query->where('id', $profissionalId))
            ->orderBy('nome')
            ->get()
            ->map(fn (stdClass $linha): array => [
                'id' => Coluna::texto($linha->id),
                'nome' => Coluna::texto($linha->nome),
                'foto_path' => Coluna::textoOuNulo($linha->foto_path),
                'dias' => $linha->dias === null ? PeriodoDaMeta::DIAS_UTEIS_PADRAO : array_map(intval(...), explode(',', Coluna::texto($linha->dias))),
            ]);
    }

    /**
     * Atendimentos do início do período mais antigo até o dia, com nome do cliente e do barbeiro.
     *
     * @return Collection<int, Linha>
     */
    private function atendimentosDesde(CarbonImmutable $inicio, CarbonImmutable $dia): Collection
    {
        return Atendimento::query()
            ->toBase()
            ->select(['atendimentos.profissional_id', 'atendimentos.data', 'atendimentos.hora', 'atendimentos.caixinha', 'atendimentos.forma_pagamento'])
            // O corte do plano vale a parte dele no plano (valor_plano), além do que foi pago.
            ->selectRaw('atendimentos.valor + atendimentos.valor_plano as valor, clientes.nome as cliente_nome, profissionais.nome as profissional_nome')
            ->leftJoin('clientes', 'clientes.id', '=', 'atendimentos.cliente_id')
            ->join('profissionais', 'profissionais.id', '=', 'atendimentos.profissional_id')
            ->whereBetween('atendimentos.data', [$inicio->toDateString(), $dia->toDateString()])
            ->orderBy('atendimentos.data')
            ->orderByRaw('atendimentos.hora asc nulls last')
            ->get()
            ->map(fn (stdClass $linha): array => [
                'profissional_id' => Coluna::texto($linha->profissional_id),
                'data' => substr(Coluna::texto($linha->data), 0, 10),
                'hora' => Coluna::textoOuNulo($linha->hora),
                'valor' => Coluna::texto($linha->valor),
                'caixinha' => Coluna::texto($linha->caixinha),
                'forma_pagamento' => Coluna::textoOuNulo($linha->forma_pagamento),
                'cliente_nome' => Coluna::textoOuNulo($linha->cliente_nome),
                'profissional_nome' => Coluna::texto($linha->profissional_nome),
            ]);
    }

    /**
     * @param  Collection<int, Linha>  $doDia
     * @param  Collection<int, Linha>  $doPeriodo
     * @param  Collection<int, Venda>  $vendas
     */
    private function barbearia(CarbonImmutable $dia, Collection $doDia, Collection $doPeriodo, Collection $vendas, ?Meta $meta): IndicadoresDaBarbeariaData
    {
        // A bebida do expositor sai à parte; o resto é produto da loja.
        $ehBebida = fn (Venda $venda): bool => $venda->getAttribute('produto_tipo') === TipoProduto::Expositor->value;
        $bebidas = $vendas->filter($ehBebida)->values();
        $produtos = $vendas->reject($ehBebida)->values();

        return new IndicadoresDaBarbeariaData(
            atendimentos: $doDia->count(),
            faturamentoCentavos: $this->somaEmCentavos($doDia->map(fn (array $linha): string => $linha['valor'])),
            vendasQuantidade: $this->quantidadeVendida($produtos),
            vendasCentavos: $this->somaEmCentavos($produtos->map(fn (Venda $venda): string => $venda->valor_total)),
            bebidasQuantidade: $this->quantidadeVendida($bebidas),
            bebidasCentavos: $this->somaEmCentavos($bebidas->map(fn (Venda $venda): string => $venda->valor_total)),
            caixinhaCentavos: $this->somaEmCentavos($doDia->map(fn (array $linha): string => $linha['caixinha'])),
            progresso: $this->progresso($meta, $dia, $doPeriodo, PeriodoDaMeta::DIAS_UTEIS_PADRAO),
        );
    }

    /**
     * @param  Barbeiro  $barbeiro
     * @param  Collection<int, Linha>  $doPeriodo
     * @param  Collection<int, Venda>  $vendas
     */
    private function cartao(array $barbeiro, CarbonImmutable $dia, Collection $doPeriodo, Collection $vendas, ?Meta $meta): CartaoDoBarbeiroData
    {
        $seus = $doPeriodo->where('profissional_id', $barbeiro['id']);
        $hoje = $seus->where('data', $dia->toDateString());

        return new CartaoDoBarbeiroData(
            id: $barbeiro['id'],
            nome: $barbeiro['nome'],
            atendimentosHoje: $hoje->count(),
            faturamentoHojeCentavos: $this->somaEmCentavos($hoje->map(fn (array $linha): string => $linha['valor'])),
            produtosVendidosHoje: $this->quantidadeVendida($vendas->where('vendedor_id', $barbeiro['id'])),
            progresso: $this->progresso($meta, $dia, $seus, $barbeiro['dias']),
            fotoUrl: Fotos::url($barbeiro['foto_path']),
        );
    }

    /**
     * @param  Collection<int, Linha>  $atendimentos  do profissional (ou de todos) desde o início do período mais antigo
     * @param  non-empty-list<int>  $diasUteis
     */
    private function progresso(?Meta $meta, CarbonImmutable $dia, Collection $atendimentos, array $diasUteis): ?ProgressoDaMetaData
    {
        if ($meta === null) {
            return null;
        }

        [$inicio, $fim] = PeriodoDaMeta::limites($meta->periodo->value, $dia);
        $realizados = $atendimentos->where('data', '>=', $inicio->toDateString())->count();
        $faltam = max(0, $meta->atendimentos - $realizados);
        $diasRestantes = PeriodoDaMeta::diasUteisRestantes($dia, $fim, $diasUteis);

        return new ProgressoDaMetaData(
            periodo: $meta->periodo->value,
            inicio: $inicio->toDateString(),
            fim: $fim->toDateString(),
            meta: $meta->atendimentos,
            realizados: $realizados,
            faltam: $faltam,
            metaDeHoje: PeriodoDaMeta::metaDeHoje($faltam, $diasRestantes),
            diasUteisRestantes: $diasRestantes,
            metaPorDia: PeriodoDaMeta::metaPorDia($meta->atendimentos, $inicio, $fim, $diasUteis),
        );
    }

    /**
     * @param  Collection<int, string>  $valores  decimais do banco ("19.90")
     */
    private function somaEmCentavos(Collection $valores): int
    {
        return $valores->reduce(fn (int $total, string $valor): int => $total + Dinheiro::centavos($valor), 0);
    }

    /**
     * @param  Collection<int, Venda>  $vendas
     */
    private function quantidadeVendida(Collection $vendas): int
    {
        return $vendas->reduce(fn (int $total, Venda $venda): int => $total + $venda->quantidade, 0);
    }
}
