<?php

declare(strict_types=1);

namespace App\Queries\Caixa;

use App\Data\Caixa\CaixaDoDiaData;
use App\Data\Caixa\EntradaPorFormaData;
use App\Data\Caixa\SituacaoDoCaixaData;
use App\Enums\FormaPagamento;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Models\Venda;
use App\Support\Coluna;
use App\Support\Dinheiro;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use stdClass;

/**
 * Caixa do dia: situação da abertura/fechamento, entradas por forma de pagamento e a conferência
 * do dinheiro (fundo de troco + tudo que entrou em dinheiro). Três consultas, sem gravar nada.
 *
 * Índices usados: caixas.data (unique), atendimentos_data_idx, vendas_data_idx.
 */
final class CaixaDoDiaQuery
{
    public function handle(CarbonImmutable $dia): CaixaDoDiaData
    {
        $data = $dia->toDateString();
        $caixa = Caixa::query()->doDia($dia)->with(['abertoPor:id,name', 'fechadoPor:id,name'])->first();
        $atendimentos = $this->somasPorForma(Atendimento::query()->toBase()->where('data', $data)->selectRaw('coalesce(sum(valor), 0) as valor, coalesce(sum(caixinha), 0) as caixinha'));
        $vendas = $this->somasPorForma(Venda::query()->toBase()->where('data', $data)->selectRaw('coalesce(sum(valor_total), 0) as valor, 0 as caixinha'));

        $entradas = array_map(fn (FormaPagamento $forma): EntradaPorFormaData => $this->entrada($forma, $atendimentos, $vendas), FormaPagamento::cases());
        $dinheiro = $entradas[array_search(FormaPagamento::Dinheiro, FormaPagamento::cases(), true)]->totalCentavos;
        $esperado = ($caixa === null ? 0 : Dinheiro::centavos($caixa->valor_abertura)) + $dinheiro;

        return new CaixaDoDiaData(
            data: $data,
            caixa: $caixa === null ? null : $this->situacao($caixa),
            atendimentos: $atendimentos->reduce(fn (int $total, array $soma): int => $total + $soma['quantidade'], 0),
            atendimentosDePlano: $atendimentos->get('')['quantidade'] ?? 0,
            entradas: $entradas,
            totalCentavos: array_sum(array_map(fn (EntradaPorFormaData $entrada): int => $entrada->totalCentavos, $entradas)),
            dinheiroEsperadoCentavos: $esperado,
            diferencaCentavos: $caixa?->valor_contado === null ? null : Dinheiro::centavos($caixa->valor_contado) - $esperado,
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

    private function situacao(Caixa $caixa): SituacaoDoCaixaData
    {
        return new SituacaoDoCaixaData(
            id: $caixa->id,
            fechado: $caixa->estaFechado(),
            abertoPor: $caixa->abertoPor->name ?? '',
            abertoAs: $caixa->aberto_em->setTimezone(Hoje::FUSO)->format('H:i'),
            valorAberturaCentavos: Dinheiro::centavos($caixa->valor_abertura),
            fechadoPor: $caixa->fechadoPor?->name,
            fechadoAs: $caixa->fechado_em?->setTimezone(Hoje::FUSO)->format('H:i'),
            valorContadoCentavos: $caixa->valor_contado === null ? null : Dinheiro::centavos($caixa->valor_contado),
            observacaoFechamento: $caixa->observacao_fechamento,
        );
    }
}
