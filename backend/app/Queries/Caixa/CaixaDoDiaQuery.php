<?php

declare(strict_types=1);

namespace App\Queries\Caixa;

use App\Data\Caixa\AtendimentoDoCaixaData;
use App\Data\Caixa\CaixaDoDiaData;
use App\Data\Caixa\EntradaPorFormaData;
use App\Data\Caixa\SaidaDoCaixaData;
use App\Data\Caixa\SituacaoDoCaixaData;
use App\Enums\FormaPagamento;
use App\Enums\TipoProduto;
use App\Models\Assinatura;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Models\Despesa;
use App\Models\Fiado;
use App\Models\Venda;
use App\Support\Coluna;
use App\Support\Dinheiro;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

/**
 * Caixa do dia: situação da abertura/fechamento, entradas por forma de pagamento, saídas, a
 * conferência do dinheiro (fundo de troco + entradas em dinheiro − saídas em dinheiro) e a lista
 * dos atendimentos lançados hoje. Sem gravar nada.
 *
 * Índices usados: caixas.data (unique), atendimentos_data_idx, vendas_data_idx, despesas_caixa_id_idx.
 */
final class CaixaDoDiaQuery
{
    public function handle(CarbonImmutable $dia): CaixaDoDiaData
    {
        $data = $dia->toDateString();
        $caixa = Caixa::query()->doDia($dia)
            ->withAggregate('abertoPor as aberto_por_nome', 'name')
            ->withAggregate('fechadoPor as fechado_por_nome', 'name')
            ->first();
        $atendimentos = $this->somasPorForma(Atendimento::query()->toBase()->where('data', $data)->selectRaw('coalesce(sum(valor), 0) as valor, coalesce(sum(caixinha), 0) as caixinha')
            ->selectRaw('count(*) filter (where valor_plano > 0) as plano_quantidade, coalesce(sum(valor_plano), 0) as plano_valor, 0 as bebida_quantidade, 0 as bebida_valor'));
        // Vendas da loja e do expositor e os combos do Clube de Vantagens vendidos no dia.
        // O valor da venda de plano vai também em plano_valor, para sair do faturamento; a bebida do
        // expositor vai também em bebida_*, para o caixa mostrar à parte.
        $expositor = "produtos.tipo = '".TipoProduto::Expositor->value."'";
        $vendidos = Venda::query()->toBase()->join('produtos', 'produtos.id', '=', 'vendas.produto_id')->where('vendas.data', $data)
            ->select(['vendas.forma_pagamento', 'vendas.valor_total as valor'])
            ->selectRaw("0 as plano_valor, case when {$expositor} then vendas.quantidade else 0 end as bebida_quantidade, case when {$expositor} then vendas.valor_total else 0 end as bebida_valor")
            ->unionAll(Assinatura::query()->toBase()->where('inicio', $data)->whereNotNull('chave_idempotencia')->select(['forma_pagamento', 'valor_pago as valor', 'valor_pago as plano_valor'])->selectRaw('0 as bebida_quantidade, 0 as bebida_valor'));
        $vendas = $this->somasPorForma(DB::query()->fromSub($vendidos, 'vendidos')->selectRaw('coalesce(sum(valor), 0) as valor, 0 as caixinha, 0 as plano_quantidade, coalesce(sum(plano_valor), 0) as plano_valor, coalesce(sum(bebida_quantidade), 0) as bebida_quantidade, coalesce(sum(bebida_valor), 0) as bebida_valor'));
        $saidas = $caixa === null ? [] : $this->saidas($caixa);
        $recebidos = $this->fiadosRecebidos($data);
        // Fiado lançado hoje: é serviço feito (faturamento), mas o dinheiro fica a receber.
        $fiado = Dinheiro::centavos($atendimentos->get(FormaPagamento::Fiado->value)['valor'] ?? '0');
        // Corte de plano: vale a parte dele no plano (faturamento), mas o dinheiro entrou na venda do plano.
        $plano = $this->doPlano($atendimentos);
        // Venda de combo ou plano: dinheiro na gaveta, mas não é faturamento; o plano fatura a cada corte.
        $vendaDePlanos = array_sum(array_map(
            fn (FormaPagamento $forma): int => Dinheiro::centavos($vendas->get($forma->value)['planoValor'] ?? '0'),
            FormaPagamento::queEntramNoCaixa(),
        ));

        $entradas = array_map(fn (FormaPagamento $forma): EntradaPorFormaData => $this->entrada($forma, $atendimentos, $vendas, $recebidos), FormaPagamento::queEntramNoCaixa());
        $dinheiro = array_sum(array_map(
            fn (EntradaPorFormaData $entrada): int => $entrada->forma === FormaPagamento::Dinheiro->value ? $entrada->totalCentavos : 0,
            $entradas,
        ));
        $total = array_sum(array_map(fn (EntradaPorFormaData $entrada): int => $entrada->totalCentavos, $entradas));
        $totalSaidas = $this->somaDasSaidas($saidas);
        $saidasEmDinheiro = $this->somaDasSaidas(array_filter($saidas, fn (SaidaDoCaixaData $saida): bool => $saida->forma === FormaPagamento::Dinheiro));
        $esperado = ($caixa === null ? 0 : Dinheiro::centavos($caixa->valor_abertura)) + $dinheiro - $saidasEmDinheiro;
        $faturamento = $fiado + $plano['centavos'] - $vendaDePlanos + array_sum(array_map(fn (EntradaPorFormaData $entrada): int => $entrada->servicosCentavos + $entrada->vendasCentavos, $entradas));
        $quantidade = $atendimentos->reduce(fn (int $soma, array $forma): int => $soma + $forma['quantidade'], 0);
        $comissoes = $this->comissoes($dia);

        return new CaixaDoDiaData(
            data: $data,
            caixa: $caixa === null ? null : $this->situacao($caixa),
            atendimentos: $quantidade,
            atendimentosDePlano: $plano['quantidade'],
            entradas: $entradas,
            totalCentavos: $total,
            saidas: $saidas,
            totalSaidasCentavos: $totalSaidas,
            saidasEmDinheiroCentavos: $saidasEmDinheiro,
            saldoDoDiaCentavos: $total - $totalSaidas,
            dinheiroEsperadoCentavos: $esperado,
            diferencaCentavos: $caixa?->valor_contado === null ? null : Dinheiro::centavos($caixa->valor_contado) - $esperado,
            atendimentosDeHoje: $this->atendimentosDeHoje($data),
            faturamentoCentavos: $faturamento,
            ticketMedioCentavos: $quantidade > 0 ? intdiv($faturamento, $quantidade) : null,
            comissoesCentavos: $comissoes,
            // O plano entra no lucro pela parte de cada corte (docs/negocio.md, 08/10), não pela venda.
            lucroCentavos: $faturamento - $comissoes - $totalSaidas,
            fiadoCentavos: $fiado,
            planoCentavos: $plano['centavos'],
            bebidasVendidas: $vendas->sum(fn (array $forma): int => $forma['bebidaQuantidade']),
        );
    }

    /**
     * Cortes de plano do dia (valor_plano > 0, mesmo com um extra pago junto) e a parte do plano
     * neles, somados das formas de pagamento.
     *
     * @param  Collection<string, array{quantidade: int, valor: string, caixinha: string, planoQuantidade: int, planoValor: string, bebidaQuantidade: int, bebidaValor: string}>  $atendimentos
     * @return array{quantidade: int, centavos: int}
     */
    private function doPlano(Collection $atendimentos): array
    {
        return [
            'quantidade' => $atendimentos->sum(fn (array $forma): int => $forma['planoQuantidade']),
            'centavos' => $atendimentos->sum(fn (array $forma): int => Dinheiro::centavos($forma['planoValor'])),
        ];
    }

    /**
     * Fiados pagos no dia ("Recebi"), somados por forma de pagamento da baixa.
     * Índice: fiados_quitado_em_idx.
     *
     * @return Collection<string, int> forma => centavos
     */
    private function fiadosRecebidos(string $data): Collection
    {
        return Fiado::query()
            ->toBase()
            ->where('quitado_em', $data)
            ->selectRaw('forma_pagamento_quitacao::text as forma, coalesce(sum(valor), 0) as valor')
            ->groupBy('forma_pagamento_quitacao')
            ->get()
            ->mapWithKeys(fn (stdClass $linha): array => [Coluna::texto($linha->forma) => Dinheiro::centavos(Coluna::texto($linha->valor))]);
    }

    /**
     * Comissão do dia em centavos: serviços pela faixa que cada barbeiro alcança no período da
     * regra dele (semana ou mês, contando até o dia), mais a comissão gravada em cada venda.
     * Corte de plano gera comissão sobre a parte dele no plano (valor_plano). Uma consulta.
     */
    private function comissoes(CarbonImmutable $dia): int
    {
        $linha = DB::selectOne(<<<'SQL'
            with producao as (
              select
                a.profissional_id,
                count(*) filter (
                  where a.data >= date_trunc(case when r.periodo = 'mensal' then 'month' else 'week' end, cast(:dia1 as date))::date
                ) as atendimentos_do_periodo,
                coalesce(sum(a.valor) filter (where a.data = cast(:dia2 as date) and a.forma_pagamento is not null), 0)
                  + coalesce(sum(a.valor_plano) filter (where a.data = cast(:dia5 as date)), 0) as servicos_do_dia
              from atendimentos a
              join regras_comissao r on r.profissional_id = a.profissional_id
              where a.data between cast(:inicio as date) and cast(:dia3 as date)
              group by a.profissional_id, r.periodo
            )
            select
              coalesce((
                select sum(round(p.servicos_do_dia * f.percentual / 100, 2))
                from producao p
                join lateral (
                  select fx.percentual from regras_comissao_faixas fx
                  where fx.profissional_id = p.profissional_id and fx.a_partir_de <= p.atendimentos_do_periodo
                  order by fx.a_partir_de desc limit 1
                ) f on true
              ), 0)
              + coalesce((select sum(v.comissao_valor) from vendas v where v.data = cast(:dia4 as date)), 0) as comissao
            SQL, [
            'dia1' => $dia->toDateString(),
            'dia2' => $dia->toDateString(),
            'dia3' => $dia->toDateString(),
            'dia4' => $dia->toDateString(),
            'dia5' => $dia->toDateString(),
            'inicio' => min($dia->startOfMonth(), $dia->startOfWeek(CarbonImmutable::MONDAY))->toDateString(),
        ]);

        return Dinheiro::centavos(Coluna::texto($linha instanceof stdClass ? $linha->comissao : '0'));
    }

    /**
     * Soma por forma de pagamento (a consulta já traz as somas de valor, caixinha, parte do plano e bebidas); a chave ''
     * agrupa quem não tem forma (corte de plano).
     *
     * @param  Builder  $consulta
     * @return Collection<string, array{quantidade: int, valor: string, caixinha: string, planoQuantidade: int, planoValor: string, bebidaQuantidade: int, bebidaValor: string}>
     */
    private function somasPorForma($consulta): Collection
    {
        return $consulta
            ->selectRaw("coalesce(forma_pagamento::text, '') as forma, count(*) as quantidade")
            ->groupBy('forma_pagamento')
            ->get()
            ->mapWithKeys(fn (stdClass $linha): array => [Coluna::texto($linha->forma) => [
                'quantidade' => Coluna::inteiro($linha->quantidade),
                'valor' => Coluna::texto($linha->valor),
                'caixinha' => Coluna::texto($linha->caixinha),
                'planoQuantidade' => Coluna::inteiro($linha->plano_quantidade),
                'planoValor' => Coluna::texto($linha->plano_valor),
                'bebidaQuantidade' => Coluna::inteiro($linha->bebida_quantidade),
                'bebidaValor' => Coluna::texto($linha->bebida_valor),
            ]]);
    }

    /**
     * @param  Collection<string, array{quantidade: int, valor: string, caixinha: string, planoQuantidade: int, planoValor: string, bebidaQuantidade: int, bebidaValor: string}>  $atendimentos
     * @param  Collection<string, array{quantidade: int, valor: string, caixinha: string, planoQuantidade: int, planoValor: string, bebidaQuantidade: int, bebidaValor: string}>  $vendas
     * @param  Collection<string, int>  $recebidos
     */
    private function entrada(FormaPagamento $forma, Collection $atendimentos, Collection $vendas, Collection $recebidos): EntradaPorFormaData
    {
        $servicos = Dinheiro::centavos($atendimentos->get($forma->value)['valor'] ?? '0');
        $caixinha = Dinheiro::centavos($atendimentos->get($forma->value)['caixinha'] ?? '0');
        $vendido = Dinheiro::centavos($vendas->get($forma->value)['valor'] ?? '0');
        $fiados = $recebidos->get($forma->value, 0);

        return new EntradaPorFormaData(
            forma: $forma->value,
            servicosCentavos: $servicos,
            caixinhaCentavos: $caixinha,
            vendasCentavos: $vendido,
            totalCentavos: $servicos + $caixinha + $vendido + $fiados,
            fiadosRecebidosCentavos: $fiados,
            bebidasCentavos: Dinheiro::centavos($vendas->get($forma->value)['bebidaValor'] ?? '0'),
        );
    }

    /**
     * Saídas registradas no caixa, na ordem em que foram lançadas, com o nome de quem recebeu o vale.
     *
     * @return array<int, SaidaDoCaixaData>
     */
    private function saidas(Caixa $caixa): array
    {
        return Despesa::query()
            ->where('caixa_id', $caixa->id)
            ->withAggregate('profissional as profissional_nome', 'nome')
            ->orderBy('criado_em')
            ->get()
            ->map(fn (Despesa $saida): SaidaDoCaixaData => new SaidaDoCaixaData(
                id: $saida->id,
                hora: $saida->criado_em?->setTimezone(Hoje::FUSO)->format('H:i') ?? '',
                descricao: $saida->descricao ?? '',
                categoria: $saida->categoria,
                forma: $saida->forma_pagamento,
                valorCentavos: Dinheiro::centavos($saida->valor),
                profissional: Coluna::textoOuNulo($saida->getAttribute('profissional_nome')),
            ))
            ->all();
    }

    /**
     * @param  array<int, SaidaDoCaixaData>  $saidas
     */
    private function somaDasSaidas(array $saidas): int
    {
        return array_sum(array_map(fn (SaidaDoCaixaData $saida): int => $saida->valorCentavos, $saidas));
    }

    private function situacao(Caixa $caixa): SituacaoDoCaixaData
    {
        return new SituacaoDoCaixaData(
            id: $caixa->id,
            fechado: $caixa->estaFechado(),
            abertoPor: Coluna::texto($caixa->getAttribute('aberto_por_nome')),
            abertoAs: $caixa->aberto_em->setTimezone(Hoje::FUSO)->format('H:i'),
            valorAberturaCentavos: Dinheiro::centavos($caixa->valor_abertura),
            fechadoPor: Coluna::textoOuNulo($caixa->getAttribute('fechado_por_nome')),
            fechadoAs: $caixa->fechado_em?->setTimezone(Hoje::FUSO)->format('H:i'),
            valorContadoCentavos: $caixa->valor_contado === null ? null : Dinheiro::centavos($caixa->valor_contado),
            observacaoFechamento: $caixa->observacao_fechamento,
        );
    }

    /**
     * Atendimentos do dia, do mais recente ao mais antigo, com os serviços juntos numa coluna
     * ("Barba + Corte militar") por string_agg: uma consulta, sem N+1.
     *
     * @return array<int, AtendimentoDoCaixaData>
     */
    private function atendimentosDeHoje(string $data): array
    {
        return Atendimento::query()
            ->toBase()
            ->selectRaw('exists (select 1 from assinatura_usos u where u.atendimento_id = atendimentos.id) as do_combo')
            ->addSelect(['atendimentos.id', 'atendimentos.hora', 'atendimentos.valor', 'atendimentos.valor_plano', 'atendimentos.caixinha', 'atendimentos.forma_pagamento', 'atendimentos.profissional_id', 'atendimentos.cliente_id', 'atendimentos.observacao', 'atendimentos.alterado_em', 'atendimentos.infantil'])
            ->selectRaw('profissionais.nome as barbeiro, clientes.nome as cliente, estilos_de_corte.nome as corte, alterou.name as alterado_por')
            ->selectRaw("(select string_agg(atendimento_servicos.servico_id::text, ',') from atendimento_servicos where atendimento_servicos.atendimento_id = atendimentos.id) as servico_ids")
            ->selectRaw("(select string_agg(servicos.nome, ' + ' order by servicos.categoria, servicos.nome) from atendimento_servicos join servicos on servicos.id = atendimento_servicos.servico_id where atendimento_servicos.atendimento_id = atendimentos.id) as servicos")
            ->join('profissionais', 'profissionais.id', '=', 'atendimentos.profissional_id')
            ->leftJoin('clientes', 'clientes.id', '=', 'atendimentos.cliente_id')
            ->leftJoin('estilos_de_corte', 'estilos_de_corte.id', '=', 'atendimentos.estilo_de_corte_id')
            ->leftJoin('users as alterou', 'alterou.id', '=', 'atendimentos.alterado_por')
            ->where('atendimentos.data', $data)
            ->orderByRaw('atendimentos.hora desc nulls last, atendimentos.criado_em desc')
            ->get()
            ->map(fn (stdClass $linha): AtendimentoDoCaixaData => new AtendimentoDoCaixaData(
                id: Coluna::texto($linha->id),
                hora: $linha->hora === null ? null : substr(Coluna::texto($linha->hora), 0, 5),
                barbeiro: Coluna::texto($linha->barbeiro),
                servicos: Coluna::textoOuNulo($linha->servicos) ?? '—',
                corte: Coluna::textoOuNulo($linha->corte),
                cliente: Coluna::textoOuNulo($linha->cliente) ?? 'Sem cadastro',
                formaPagamento: Coluna::textoOuNulo($linha->forma_pagamento),
                valorCentavos: Dinheiro::centavos(Coluna::texto($linha->valor)),
                caixinhaCentavos: Dinheiro::centavos(Coluna::texto($linha->caixinha)),
                profissionalId: Coluna::texto($linha->profissional_id),
                servicoIds: self::ids(Coluna::textoOuNulo($linha->servico_ids)),
                clienteId: Coluna::textoOuNulo($linha->cliente_id),
                observacao: Coluna::textoOuNulo($linha->observacao),
                alteradoPor: Coluna::textoOuNulo($linha->alterado_por),
                alteradoEm: self::horaDe(Coluna::textoOuNulo($linha->alterado_em)),
                doCombo: (bool) $linha->do_combo,
                planoCentavos: Dinheiro::centavos(Coluna::texto($linha->valor_plano)),
                infantil: (bool) $linha->infantil,
            ))
            ->all();
    }

    /**
     * "a,b" → ["a", "b"]; sem serviço, lista vazia.
     *
     * @return list<string>
     */
    private static function ids(?string $juntos): array
    {
        return $juntos === null ? [] : explode(',', $juntos);
    }

    /** Hora da alteração no fuso da barbearia ("10:40"). */
    private static function horaDe(?string $momento): ?string
    {
        return $momento === null ? null : CarbonImmutable::parse($momento)->setTimezone(Hoje::FUSO)->format('H:i');
    }
}
