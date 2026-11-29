<?php

declare(strict_types=1);

namespace App\Queries\Cadastros;

use App\Data\Cadastros\BarbeiroDoMesData;
use App\Data\Cadastros\PosicaoNoRankingData;
use App\Data\Cadastros\RankingDosBarbeirosData;
use App\Enums\TipoProduto;
use App\Models\Atendimento;
use App\Models\Venda;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Support\Collection;

/**
 * O ranking do mês (gamificação): os barbeiros da tela Barbeiros ordenados por atendimentos, por
 * serviços vendidos (corte + barba contam 2), por unidades de produto de revenda vendidas (o
 * expositor não conta) e por faturado. Quem empata divide a posição
 * (1, 1, 3) e aparece em ordem de nome.
 *
 * Índices usados: atendimentos (data), a PK de atendimento_servicos e vendas (data).
 */
final class RankingDosBarbeirosQuery
{
    public function __construct(private BarbeirosDoMesQuery $barbeiros) {}

    public function handle(CarbonImmutable $mes): RankingDosBarbeirosData
    {
        $barbeiros = collect($this->barbeiros->handle($mes));
        $servicos = $this->servicosPorBarbeiro($mes);
        $produtos = $this->produtosPorBarbeiro($mes);

        return new RankingDosBarbeirosData(
            mes: $mes->format('Y-m'),
            atendimentos: self::podio($barbeiros, fn (BarbeiroDoMesData $b): int => $b->cortes),
            servicos: self::podio($barbeiros, fn (BarbeiroDoMesData $b): int => $servicos->get($b->id, 0)),
            produtos: self::podio($barbeiros, fn (BarbeiroDoMesData $b): int => $produtos->get($b->id, 0)),
            faturamento: self::podio($barbeiros, fn (BarbeiroDoMesData $b): int => $b->faturadoCentavos ?? 0),
        );
    }

    /** @return Collection<string, int> */
    private function servicosPorBarbeiro(CarbonImmutable $mes): Collection
    {
        return Atendimento::query()
            ->toBase()
            ->join('atendimento_servicos', 'atendimento_servicos.atendimento_id', '=', 'atendimentos.id')
            ->whereBetween('atendimentos.data', [$mes->startOfMonth()->toDateString(), $mes->endOfMonth()->toDateString()])
            ->groupBy('atendimentos.profissional_id')
            ->selectRaw('atendimentos.profissional_id, count(*) as servicos')
            ->get()
            ->mapWithKeys(fn (object $linha): array => [
                (string) ($linha->profissional_id ?? '') => is_numeric($linha->servicos ?? null) ? (int) $linha->servicos : 0,
            ]);
    }

    /** @return Collection<string, int> */
    private function produtosPorBarbeiro(CarbonImmutable $mes): Collection
    {
        return Venda::query()
            ->toBase()
            ->join('produtos', 'produtos.id', '=', 'vendas.produto_id')
            ->where('produtos.tipo', TipoProduto::Revenda->value)
            ->whereNotNull('vendas.vendedor_id')
            ->whereBetween('vendas.data', [$mes->startOfMonth()->toDateString(), $mes->endOfMonth()->toDateString()])
            ->groupBy('vendas.vendedor_id')
            ->selectRaw('vendas.vendedor_id, sum(vendas.quantidade) as produtos')
            ->get()
            ->mapWithKeys(fn (object $linha): array => [
                (string) ($linha->vendedor_id ?? '') => is_numeric($linha->produtos ?? null) ? (int) $linha->produtos : 0,
            ]);
    }

    /**
     * @param  Collection<int, BarbeiroDoMesData>  $barbeiros
     * @param  Closure(BarbeiroDoMesData): int  $valor
     * @return array<int, PosicaoNoRankingData>
     */
    private static function podio(Collection $barbeiros, Closure $valor): array
    {
        $ordenados = $barbeiros
            ->sortBy([fn (BarbeiroDoMesData $a, BarbeiroDoMesData $b): int => $valor($b) <=> $valor($a), ['nome', 'asc']])
            ->values();

        $podio = [];
        foreach ($ordenados as $indice => $barbeiro) {
            $anterior = $podio[$indice - 1] ?? null;
            $podio[] = new PosicaoNoRankingData(
                posicao: $anterior !== null && $anterior->valor === $valor($barbeiro) ? $anterior->posicao : $indice + 1,
                id: $barbeiro->id,
                nome: $barbeiro->nome,
                fotoUrl: $barbeiro->fotoUrl,
                valor: $valor($barbeiro),
            );
        }

        return $podio;
    }
}
