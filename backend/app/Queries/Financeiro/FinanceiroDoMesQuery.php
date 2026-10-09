<?php

declare(strict_types=1);

namespace App\Queries\Financeiro;

use App\Data\Caixa\EntradaPorFormaData;
use App\Data\Financeiro\ComparacaoDoMesData;
use App\Data\Financeiro\DiaDoFinanceiroData;
use App\Data\Financeiro\FechamentoDoMesData;
use App\Data\Financeiro\FinanceiroDoMesData;
use App\Data\Financeiro\SaidaPorCategoriaData;
use App\Enums\CategoriaDespesa;
use App\Enums\FormaPagamento;
use App\Models\FechamentoMensal;
use App\Support\Coluna;
use App\Support\Dinheiro;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use stdClass;

/**
 * O mês do Financeiro: começa no dia 1 e vai até o último dia (o mês corrente, até hoje). Soma o
 * relatório dia a dia (DiasDoMesQuery), as entradas por forma de pagamento e as saídas por
 * categoria, compara com o mês anterior no mesmo trecho e traz o fechamento, se o mês já foi
 * fechado. O lucro do mês desconta os salários fixos (SalariosDoMesQuery). Sete consultas, sem
 * gravar nada.
 *
 * Índices usados: os de DiasDoMesQuery e fechamentos_mensais.mes (unique).
 */
final class FinanceiroDoMesQuery
{
    public function __construct(
        private readonly DiasDoMesQuery $diasDoMes,
        private readonly SalariosDoMesQuery $salariosDoMes,
    ) {}

    public function handle(CarbonImmutable $mes): FinanceiroDoMesData
    {
        $inicio = $mes->startOfMonth();
        $ultimoDia = $inicio->endOfMonth()->startOfDay();
        $hoje = Hoje::data();
        $fim = min($ultimoDia, $hoje);
        $dias = $this->diasDoMes->handle($inicio, $fim);
        $fechamento = $this->fechamento($inicio);
        $soma = fn (callable $campo): int => (int) array_sum(array_map($campo, $dias));
        $salarios = $this->salariosDoMes->handle($inicio);

        return new FinanceiroDoMesData(
            mes: $inicio->format('Y-m'),
            atendimentos: $soma(fn (DiaDoFinanceiroData $dia): int => $dia->atendimentos),
            servicosCentavos: $soma(fn (DiaDoFinanceiroData $dia): int => $dia->servicosCentavos),
            caixinhaCentavos: $soma(fn (DiaDoFinanceiroData $dia): int => $dia->caixinhaCentavos),
            vendasCentavos: $soma(fn (DiaDoFinanceiroData $dia): int => $dia->vendasCentavos),
            entradasCentavos: $soma(fn (DiaDoFinanceiroData $dia): int => $dia->entradasCentavos),
            comissoesCentavos: $soma(fn (DiaDoFinanceiroData $dia): int => $dia->comissoesCentavos),
            saidasCentavos: $soma(fn (DiaDoFinanceiroData $dia): int => $dia->saidasCentavos),
            lucroCentavos: $soma(fn (DiaDoFinanceiroData $dia): int => $dia->lucroCentavos) - $salarios,
            entradasPorForma: $this->entradasPorForma($inicio, $ultimoDia),
            dias: $dias,
            diasComCaixaAberto: array_values(array_map(
                fn (DiaDoFinanceiroData $dia): string => $dia->data,
                array_filter($dias, fn (DiaDoFinanceiroData $dia): bool => $dia->caixa === 'aberto'),
            )),
            fechamento: $fechamento,
            podeFechar: $fechamento === null && $ultimoDia->lessThan($hoje),
            saidasPorCategoria: $this->saidasPorCategoria($inicio, $ultimoDia),
            mesAnterior: $this->mesAnterior($inicio, $fim, $fim->equalTo($ultimoDia)),
            atendimentosInfantis: $soma(fn (DiaDoFinanceiroData $dia): int => $dia->infantis),
            salariosCentavos: $salarios,
            planoCentavos: $soma(fn (DiaDoFinanceiroData $dia): int => $dia->planoCentavos),
            vendaDePlanosCentavos: $soma(fn (DiaDoFinanceiroData $dia): int => $dia->vendaDePlanosCentavos),
        );
    }

    /**
     * O mês anterior até o mesmo dia (ou inteiro, se o mês pedido já terminou), para comparar.
     */
    private function mesAnterior(CarbonImmutable $inicio, CarbonImmutable $fim, bool $mesInteiro): ComparacaoDoMesData
    {
        $anterior = $inicio->subMonthNoOverflow();
        $ultimoDia = $anterior->endOfMonth()->startOfDay();
        $ate = $mesInteiro ? $ultimoDia : min($ultimoDia, $anterior->addDays($fim->day - 1));
        $dias = $this->diasDoMes->handle($anterior, $ate);

        return new ComparacaoDoMesData(
            mes: $anterior->format('Y-m'),
            ateODia: $ate->toDateString(),
            atendimentos: array_sum(array_map(fn (DiaDoFinanceiroData $dia): int => $dia->atendimentos, $dias)),
            entradasCentavos: array_sum(array_map(fn (DiaDoFinanceiroData $dia): int => $dia->entradasCentavos, $dias)),
            lucroCentavos: array_sum(array_map(fn (DiaDoFinanceiroData $dia): int => $dia->lucroCentavos, $dias)) - $this->salariosDoMes->handle($anterior),
        );
    }

    /**
     * Saídas do caixa no mês por categoria, na ordem de CategoriaDespesa, só as que tiveram saída.
     *
     * @return list<SaidaPorCategoriaData>
     */
    private function saidasPorCategoria(CarbonImmutable $inicio, CarbonImmutable $fim): array
    {
        $somas = DB::table('despesas')
            ->join('caixas', 'caixas.id', '=', 'despesas.caixa_id')
            ->whereBetween('caixas.data', [$inicio->toDateString(), $fim->toDateString()])
            ->groupBy('despesas.categoria')
            ->selectRaw('despesas.categoria, sum(despesas.valor) as total')
            ->pluck('total', 'categoria');
        $saidas = [];

        foreach (CategoriaDespesa::cases() as $categoria) {
            $total = Dinheiro::centavos(Coluna::texto($somas->get($categoria->value, '0')));

            if ($total > 0) {
                $saidas[] = new SaidaPorCategoriaData($categoria->value, $total);
            }
        }

        return $saidas;
    }

    /**
     * Entradas do mês por forma de pagamento, na ordem de FormaPagamento, com zero onde não entrou nada.
     *
     * @return list<EntradaPorFormaData>
     */
    private function entradasPorForma(CarbonImmutable $inicio, CarbonImmutable $fim): array
    {
        $linhas = DB::select(<<<'SQL'
            select m.forma, sum(m.servicos) as servicos, sum(m.caixinha) as caixinha, sum(m.vendas) as vendas from (
              select a.forma_pagamento as forma, a.valor as servicos, a.caixinha, 0::numeric as vendas
              from atendimentos a where a.data between cast(? as date) and cast(? as date) and a.forma_pagamento is not null
              union all
              select v.forma_pagamento, 0::numeric, 0::numeric, v.valor_total
              from vendas v where v.data between cast(? as date) and cast(? as date) and v.forma_pagamento is not null
              union all
              select s.forma_pagamento, 0::numeric, 0::numeric, s.valor_pago
              from assinaturas s where s.inicio between cast(? as date) and cast(? as date) and s.chave_idempotencia is not null and s.forma_pagamento is not null
            ) m
            group by m.forma
            SQL, array_merge(...array_fill(0, 3, [$inicio->toDateString(), $fim->toDateString()])));
        $somas = [];

        foreach ($linhas as $linha) {
            if ($linha instanceof stdClass) {
                $somas[Coluna::texto($linha->forma)] = $linha;
            }
        }

        return array_map(fn (FormaPagamento $forma): EntradaPorFormaData => self::entrada($forma, $somas[$forma->value] ?? null), FormaPagamento::cases());
    }

    private static function entrada(FormaPagamento $forma, ?stdClass $linha): EntradaPorFormaData
    {
        $servicos = Dinheiro::centavos(Coluna::texto($linha->servicos ?? '0'));
        $caixinha = Dinheiro::centavos(Coluna::texto($linha->caixinha ?? '0'));
        $vendas = Dinheiro::centavos(Coluna::texto($linha->vendas ?? '0'));

        return new EntradaPorFormaData($forma->value, $servicos, $caixinha, $vendas, $servicos + $caixinha + $vendas);
    }

    private function fechamento(CarbonImmutable $inicio): ?FechamentoDoMesData
    {
        $fechamento = FechamentoMensal::query()
            ->whereDate('mes', $inicio->toDateString())
            ->withAggregate('fechadoPor as fechado_por_nome', 'name')
            ->first();

        return $fechamento === null ? null : new FechamentoDoMesData(
            fechadoPor: Coluna::texto($fechamento->getAttribute('fechado_por_nome')),
            fechadoEm: $fechamento->fechado_em->setTimezone(Hoje::FUSO)->format('d/m/Y H:i'),
            observacao: $fechamento->observacao,
            entradasCentavos: Dinheiro::centavos($fechamento->entradas_pix) + Dinheiro::centavos($fechamento->entradas_dinheiro) + Dinheiro::centavos($fechamento->entradas_cartao),
            lucroCentavos: Dinheiro::centavos($fechamento->lucro),
        );
    }
}
