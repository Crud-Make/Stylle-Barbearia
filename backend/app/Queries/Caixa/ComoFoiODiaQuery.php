<?php

declare(strict_types=1);

namespace App\Queries\Caixa;

use App\Data\Caixa\ComoFoiODiaData;
use App\Enums\RecordeDoDia;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Models\Meta;
use App\Support\Coluna;
use App\Support\Dinheiro;
use App\Support\PeriodoDaMeta;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use stdClass;

/**
 * Placar do cartão "Como foi o dia" (docs/negocio.md, 27/09): só existe com o caixa do dia fechado.
 * Só leitura, três consultas: o caixa do dia, a meta da barbearia e os atendimentos agrupados por dia
 * nos últimos 60 dias (atendimentos_data_idx), que bastam para semana passada, mês e sequência.
 *
 * @phpstan-type Dia array{atendimentos: int, centavos: int}
 */
final class ComoFoiODiaQuery
{
    /** Até onde a sequência olha para trás. */
    private const int JANELA_EM_DIAS = 60;

    public function handle(CarbonImmutable $dia): ?ComoFoiODiaData
    {
        $dia = $dia->startOfDay();

        if (! Caixa::doDia($dia)->whereNotNull('fechado_em')->exists()) {
            return null;
        }

        $porDia = $this->atendimentosPorDia($dia);
        $hoje = $porDia->get($dia->toDateString(), ['atendimentos' => 0, 'centavos' => 0]);
        $meta = Meta::query()->whereNull('profissional_id')->first();

        return new ComoFoiODiaData(
            data: $dia->toDateString(),
            atendimentos: $hoje['atendimentos'],
            faturamentoCentavos: $hoje['centavos'],
            diferencaParaSemanaPassada: $this->contraASemanaPassada($porDia, $dia, $hoje['atendimentos']),
            recorde: $this->recorde($porDia, $dia, $hoje['atendimentos']),
            meta: $meta?->atendimentos,
            realizadosNaMeta: $meta === null ? 0 : $this->realizadosNaMeta($porDia, $meta, $dia),
            sequencia: $meta === null ? 0 : $this->sequencia($porDia, $meta, $dia),
        );
    }

    /**
     * Dias com atendimento na janela, do mais novo para o mais antigo, com quantos e o faturado
     * (serviços, sem caixinha, como no Painel).
     *
     * @return Collection<string, Dia>
     */
    private function atendimentosPorDia(CarbonImmutable $dia): Collection
    {
        return Atendimento::query()
            ->toBase()
            ->selectRaw('data, count(*) as atendimentos, sum(valor + valor_plano) as total')
            ->whereBetween('data', [$dia->subDays(self::JANELA_EM_DIAS)->toDateString(), $dia->toDateString()])
            ->groupBy('data')
            ->orderByDesc('data')
            ->get()
            ->mapWithKeys(fn (stdClass $linha): array => [
                substr(Coluna::texto($linha->data), 0, 10) => [
                    'atendimentos' => Coluna::inteiro($linha->atendimentos),
                    'centavos' => Dinheiro::centavos(Coluna::texto($linha->total)),
                ],
            ]);
    }

    /**
     * @param  Collection<string, Dia>  $porDia
     */
    private function contraASemanaPassada(Collection $porDia, CarbonImmutable $dia, int $hoje): ?int
    {
        $passada = $porDia->get($dia->subWeek()->toDateString());

        return $passada === null ? null : $hoje - $passada['atendimentos'];
    }

    /**
     * Melhor dia do mês vence melhor dia da semana; empate não é recorde, e sem dia anterior no mês
     * não há com quem comparar.
     *
     * @param  Collection<string, Dia>  $porDia
     */
    private function recorde(Collection $porDia, CarbonImmutable $dia, int $hoje): ?RecordeDoDia
    {
        $inicioDoMes = $dia->startOfMonth()->toDateString();
        $anteriores = $porDia->filter(fn (array $valores, string $data): bool => $data >= $inicioDoMes && $data < $dia->toDateString());

        if ($anteriores->isEmpty()) {
            return null;
        }

        if ($hoje > $this->maisAtendimentos($anteriores)) {
            return RecordeDoDia::Mes;
        }

        $mesmoDiaDaSemana = $anteriores->filter(fn (array $valores, string $data): bool => CarbonImmutable::parse($data)->dayOfWeek === $dia->dayOfWeek);

        return $mesmoDiaDaSemana->isNotEmpty() && $hoje > $this->maisAtendimentos($mesmoDiaDaSemana) ? RecordeDoDia::DiaDaSemana : null;
    }

    /**
     * @param  Collection<string, Dia>  $porDia
     */
    private function realizadosNaMeta(Collection $porDia, Meta $meta, CarbonImmutable $dia): int
    {
        [$inicio] = PeriodoDaMeta::limites($meta->periodo->value, $dia);

        return $porDia
            ->filter(fn (array $valores, string $data): bool => $data >= $inicio->toDateString())
            ->reduce(fn (int $total, array $valores): int => $total + $valores['atendimentos'], 0);
    }

    /**
     * Dias trabalhados seguidos, do dia para trás, com pelo menos o ritmo da meta. Dia sem atendimento
     * não está na lista, então não conta nem quebra; o próprio dia sem atendimento zera a sequência.
     *
     * @param  Collection<string, Dia>  $porDia
     */
    private function sequencia(Collection $porDia, Meta $meta, CarbonImmutable $dia): int
    {
        if (! $porDia->has($dia->toDateString())) {
            return 0;
        }

        $seguidos = 0;

        foreach ($porDia as $data => $valores) {
            if ($valores['atendimentos'] < $this->ritmo($meta, CarbonImmutable::parse($data))) {
                break;
            }

            $seguidos++;
        }

        return $seguidos;
    }

    /**
     * O ritmo da meta no período que contém o dia (o mesmo `metaPorDia` do Painel).
     */
    private function ritmo(Meta $meta, CarbonImmutable $dia): int
    {
        [$inicio, $fim] = PeriodoDaMeta::limites($meta->periodo->value, $dia);

        return PeriodoDaMeta::metaPorDia($meta->atendimentos, $inicio, $fim, PeriodoDaMeta::DIAS_UTEIS_PADRAO);
    }

    /**
     * @param  Collection<string, Dia>  $dias
     */
    private function maisAtendimentos(Collection $dias): int
    {
        return $dias->reduce(fn (int $maior, array $valores): int => max($maior, $valores['atendimentos']), 0);
    }
}
