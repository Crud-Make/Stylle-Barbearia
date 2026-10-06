<?php

declare(strict_types=1);

namespace App\Queries\Painel;

use App\Data\Painel\DiaDoBarbeiroData;
use App\Data\Painel\DiaDoGraficoData;
use App\Data\Painel\FaixaDeHorarioData;
use App\Data\Painel\FatiaDePagamentoData;
use App\Data\Painel\FiltroDoPainelData;
use App\Data\Painel\GraficosDoPainelData;
use App\Models\Atendimento;
use App\Support\CacheComLock;
use App\Support\Coluna;
use App\Support\Dinheiro;
use App\Support\PainelEmCache;
use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use stdClass;

/**
 * Os gráficos do painel, em quatro consultas agregadas (group by, sem N+1): cortes por dia nos
 * últimos 14 dias, formas de pagamento do dia, horários mais cheios dos últimos 30 dias e os cortes
 * de cada barbeiro nos últimos 7 dias, para o mini-gráfico do cartão. Só
 * leitura, em cache como o resumo. Barbeiro vê só os próprios números (o filtro já vem com o id).
 *
 * Índices usados: atendimentos_data_idx (faixa de dias) e atendimentos_profissional_data_idx
 * (quando o filtro traz um barbeiro).
 */
final class GraficosDoPainelQuery
{
    private const int SEGUNDOS_EM_CACHE = 30;

    private const int DIAS_NA_BARRA = 14;

    private const int DIAS_DE_HORARIO = 30;

    /** Dias no mini-gráfico do cartão do barbeiro. */
    private const int DIAS_NO_CARTAO = 7;

    /** Tamanho da faixa de horário, em horas. */
    private const int HORAS_NA_FAIXA = 2;

    public function handle(FiltroDoPainelData $filtro): GraficosDoPainelData
    {
        $dia = $filtro->data->startOfDay();
        $chave = PainelEmCache::chave("graficos:{$dia->toDateString()}", $filtro->profissionalId);

        $graficos = CacheComLock::lembrar($chave, self::SEGUNDOS_EM_CACHE, fn (): GraficosDoPainelData => $this->montar($dia, $filtro->profissionalId));

        return $graficos instanceof GraficosDoPainelData ? $graficos : $this->montar($dia, $filtro->profissionalId);
    }

    private function montar(CarbonImmutable $dia, ?string $profissionalId): GraficosDoPainelData
    {
        return new GraficosDoPainelData(
            porDia: $this->porDia($dia, $profissionalId),
            formasDePagamento: $this->formasDePagamento($dia, $profissionalId),
            horarios: $this->horarios($dia, $profissionalId),
            porBarbeiroPorDia: $this->porBarbeiroPorDia($dia, $profissionalId),
        );
    }

    /**
     * Cortes de cada barbeiro nos últimos 7 dias, para o mini-gráfico do cartão. Dia sem corte não
     * vem: a tela completa com zero, que é mais barato do que trazer a grade inteira.
     *
     * @return array<int, DiaDoBarbeiroData>
     */
    private function porBarbeiroPorDia(CarbonImmutable $dia, ?string $profissionalId): array
    {
        return $this->atendimentosEntre($dia->subDays(self::DIAS_NO_CARTAO - 1), $dia, $profissionalId)
            ->selectRaw('profissional_id, data, count(*) as atendimentos')
            ->groupByRaw('1, 2')
            ->orderByRaw('1, 2')
            ->get()
            ->map(fn (stdClass $linha): DiaDoBarbeiroData => new DiaDoBarbeiroData(
                profissionalId: Coluna::texto($linha->profissional_id),
                data: substr(Coluna::texto($linha->data), 0, 10),
                atendimentos: Coluna::inteiro($linha->atendimentos),
            ))
            ->all();
    }

    /**
     * Um item por dia, do mais antigo ao dia pedido. Dia sem atendimento entra zerado.
     *
     * @return array<int, DiaDoGraficoData>
     */
    private function porDia(CarbonImmutable $dia, ?string $profissionalId): array
    {
        $inicio = $dia->subDays(self::DIAS_NA_BARRA - 1);

        $linhas = $this->atendimentosEntre($inicio, $dia, $profissionalId)
            ->selectRaw('data, count(*) as atendimentos, coalesce(sum(valor + valor_plano), 0) as faturamento')
            ->groupBy('data')
            ->get()
            ->keyBy(fn (stdClass $linha): string => substr(Coluna::texto($linha->data), 0, 10));

        return array_map(
            fn (int $passo): DiaDoGraficoData => $this->diaDoGrafico($inicio->addDays($passo)->toDateString(), $linhas),
            range(0, self::DIAS_NA_BARRA - 1),
        );
    }

    /**
     * @param  Collection<string, stdClass>  $linhas
     */
    private function diaDoGrafico(string $data, Collection $linhas): DiaDoGraficoData
    {
        $linha = $linhas->get($data);

        return new DiaDoGraficoData(
            data: $data,
            atendimentos: $linha === null ? 0 : Coluna::inteiro($linha->atendimentos),
            faturamentoCentavos: $linha === null ? 0 : Dinheiro::centavos(Coluna::texto($linha->faturamento)),
        );
    }

    /**
     * Formas de pagamento do dia, da que mais rendeu para a que menos rendeu. Corte do combo (ou
     * plano) sem nada pago não tem forma no banco e entra como "combo", com a parte do plano.
     *
     * @return array<int, FatiaDePagamentoData>
     */
    private function formasDePagamento(CarbonImmutable $dia, ?string $profissionalId): array
    {
        return $this->atendimentosEntre($dia, $dia, $profissionalId)
            ->selectRaw('forma_pagamento, count(*) as atendimentos, coalesce(sum(case when forma_pagamento is null then valor_plano else valor end), 0) as valor')
            ->groupBy('forma_pagamento')
            ->orderByRaw('coalesce(sum(case when forma_pagamento is null then valor_plano else valor end), 0) desc')
            ->get()
            ->map(fn (stdClass $linha): FatiaDePagamentoData => new FatiaDePagamentoData(
                forma: Coluna::textoOuNulo($linha->forma_pagamento) ?? 'combo',
                atendimentos: Coluna::inteiro($linha->atendimentos),
                valorCentavos: Dinheiro::centavos(Coluna::texto($linha->valor)),
            ))
            ->all();
    }

    /**
     * Cortes por dia da semana e faixa de duas horas, nos últimos 30 dias. Atendimento lançado sem
     * hora (caixa de dia passado) fica de fora: não dá para dizer quando foi.
     *
     * @return array<int, FaixaDeHorarioData>
     */
    private function horarios(CarbonImmutable $dia, ?string $profissionalId): array
    {
        $faixa = self::HORAS_NA_FAIXA;

        return $this->atendimentosEntre($dia->subDays(self::DIAS_DE_HORARIO - 1), $dia, $profissionalId)
            ->selectRaw("extract(isodow from data) as dia_semana, floor(extract(hour from hora) / {$faixa}) * {$faixa} as hora, count(*) as atendimentos")
            ->whereNotNull('hora')
            ->groupByRaw('1, 2')
            ->orderByRaw('1, 2')
            ->get()
            ->map(fn (stdClass $linha): FaixaDeHorarioData => new FaixaDeHorarioData(
                diaSemana: Coluna::inteiro($linha->dia_semana),
                hora: Coluna::inteiro($linha->hora),
                atendimentos: Coluna::inteiro($linha->atendimentos),
            ))
            ->all();
    }

    private function atendimentosEntre(CarbonImmutable $inicio, CarbonImmutable $fim, ?string $profissionalId): Builder
    {
        return Atendimento::query()
            ->toBase()
            ->whereBetween('data', [$inicio->toDateString(), $fim->toDateString()])
            ->when($profissionalId !== null, fn (Builder $query): Builder => $query->where('profissional_id', $profissionalId));
    }
}
