<?php

declare(strict_types=1);

namespace App\Queries\Caixa;

use App\Data\Caixa\AtendimentoDoCaixaData;
use App\Data\Caixa\CaixaDoDiaData;
use App\Data\Caixa\EntradaPorFormaData;
use App\Data\Caixa\SaidaDoCaixaData;
use App\Data\Caixa\SituacaoDoCaixaData;
use App\Enums\FormaPagamento;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Models\Despesa;
use App\Models\Venda;
use App\Support\Coluna;
use App\Support\Dinheiro;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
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
        $atendimentos = $this->somasPorForma(Atendimento::query()->toBase()->where('data', $data)->selectRaw('coalesce(sum(valor), 0) as valor, coalesce(sum(caixinha), 0) as caixinha'));
        $vendas = $this->somasPorForma(Venda::query()->toBase()->where('data', $data)->selectRaw('coalesce(sum(valor_total), 0) as valor, 0 as caixinha'));
        $saidas = $caixa === null ? [] : $this->saidas($caixa);

        $entradas = array_map(fn (FormaPagamento $forma): EntradaPorFormaData => $this->entrada($forma, $atendimentos, $vendas), FormaPagamento::cases());
        $dinheiro = $entradas[array_search(FormaPagamento::Dinheiro, FormaPagamento::cases(), true)]->totalCentavos;
        $total = array_sum(array_map(fn (EntradaPorFormaData $entrada): int => $entrada->totalCentavos, $entradas));
        $totalSaidas = $this->somaDasSaidas($saidas);
        $saidasEmDinheiro = $this->somaDasSaidas(array_filter($saidas, fn (SaidaDoCaixaData $saida): bool => $saida->forma === FormaPagamento::Dinheiro));
        $esperado = ($caixa === null ? 0 : Dinheiro::centavos($caixa->valor_abertura)) + $dinheiro - $saidasEmDinheiro;

        return new CaixaDoDiaData(
            data: $data,
            caixa: $caixa === null ? null : $this->situacao($caixa),
            atendimentos: $atendimentos->reduce(fn (int $soma, array $forma): int => $soma + $forma['quantidade'], 0),
            atendimentosDePlano: $atendimentos->get('')['quantidade'] ?? 0,
            entradas: $entradas,
            totalCentavos: $total,
            saidas: $saidas,
            totalSaidasCentavos: $totalSaidas,
            saidasEmDinheiroCentavos: $saidasEmDinheiro,
            saldoDoDiaCentavos: $total - $totalSaidas,
            dinheiroEsperadoCentavos: $esperado,
            diferencaCentavos: $caixa?->valor_contado === null ? null : Dinheiro::centavos($caixa->valor_contado) - $esperado,
            atendimentosDeHoje: $this->atendimentosDeHoje($data),
        );
    }

    /**
     * Soma por forma de pagamento (a consulta já traz as somas de valor e caixinha); a chave ''
     * agrupa quem não tem forma (corte de plano).
     *
     * @param  Builder  $consulta
     * @return Collection<string, array{quantidade: int, valor: string, caixinha: string}>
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
            ]]);
    }

    /**
     * @param  Collection<string, array{quantidade: int, valor: string, caixinha: string}>  $atendimentos
     * @param  Collection<string, array{quantidade: int, valor: string, caixinha: string}>  $vendas
     */
    private function entrada(FormaPagamento $forma, Collection $atendimentos, Collection $vendas): EntradaPorFormaData
    {
        $servicos = Dinheiro::centavos($atendimentos->get($forma->value)['valor'] ?? '0');
        $caixinha = Dinheiro::centavos($atendimentos->get($forma->value)['caixinha'] ?? '0');
        $vendido = Dinheiro::centavos($vendas->get($forma->value)['valor'] ?? '0');

        return new EntradaPorFormaData(
            forma: $forma->value,
            servicosCentavos: $servicos,
            caixinhaCentavos: $caixinha,
            vendasCentavos: $vendido,
            totalCentavos: $servicos + $caixinha + $vendido,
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
            ->select(['atendimentos.id', 'atendimentos.hora', 'atendimentos.valor', 'atendimentos.caixinha', 'atendimentos.forma_pagamento'])
            ->selectRaw('profissionais.nome as barbeiro, clientes.nome as cliente')
            ->selectRaw("(select string_agg(servicos.nome, ' + ' order by servicos.categoria, servicos.nome) from atendimento_servicos join servicos on servicos.id = atendimento_servicos.servico_id where atendimento_servicos.atendimento_id = atendimentos.id) as servicos")
            ->join('profissionais', 'profissionais.id', '=', 'atendimentos.profissional_id')
            ->leftJoin('clientes', 'clientes.id', '=', 'atendimentos.cliente_id')
            ->where('atendimentos.data', $data)
            ->orderByRaw('atendimentos.hora desc nulls last, atendimentos.criado_em desc')
            ->get()
            ->map(fn (stdClass $linha): AtendimentoDoCaixaData => new AtendimentoDoCaixaData(
                id: Coluna::texto($linha->id),
                hora: $linha->hora === null ? null : substr(Coluna::texto($linha->hora), 0, 5),
                barbeiro: Coluna::texto($linha->barbeiro),
                servicos: Coluna::textoOuNulo($linha->servicos) ?? '—',
                cliente: Coluna::textoOuNulo($linha->cliente) ?? 'Sem cadastro',
                formaPagamento: Coluna::textoOuNulo($linha->forma_pagamento),
                valorCentavos: Dinheiro::centavos(Coluna::texto($linha->valor)),
                caixinhaCentavos: Dinheiro::centavos(Coluna::texto($linha->caixinha)),
            ))
            ->all();
    }
}
