<?php

declare(strict_types=1);

namespace App\Support;

use Carbon\CarbonImmutable;

/**
 * Os limites do período escolhido no Meu painel e do período anterior de mesmo tamanho (ontem, a
 * semana passada, o mês passado). Período ainda correndo compara até o mesmo ponto ("dias 1 a 5
 * contra dias 1 a 5"); período terminado compara inteiro (docs/negocio.md, 05/10/2026).
 */
final readonly class JanelaDoMeuPainel
{
    private function __construct(
        public CarbonImmutable $inicio,
        public CarbonImmutable $fim,
        public CarbonImmutable $anteriorInicio,
        public CarbonImmutable $anteriorFim,
    ) {}

    /**
     * @param  string  $janela  "dia", "semana" ou "mes" (App\Enums\JanelaDoPainel)
     */
    public static function de(string $janela, CarbonImmutable $data, CarbonImmutable $hoje): self
    {
        [$inicio, $fim] = self::limites($janela, $data->startOfDay());
        [$anteriorInicio, $anteriorFimInteiro] = self::limites($janela, self::antes($janela, $inicio));

        if ($fim->lessThanOrEqualTo($hoje->startOfDay())) {
            return new self($inicio, $fim, $anteriorInicio, $anteriorFimInteiro);
        }

        $mesmoPonto = $anteriorInicio->addDays((int) $inicio->diffInDays($hoje->startOfDay()));

        return new self($inicio, $fim, $anteriorInicio, $mesmoPonto->min($anteriorFimInteiro));
    }

    /**
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    private static function limites(string $janela, CarbonImmutable $dia): array
    {
        return match ($janela) {
            'mes' => [$dia->startOfMonth(), $dia->endOfMonth()->startOfDay()],
            'semana' => [$dia->startOfWeek(CarbonImmutable::MONDAY), $dia->endOfWeek(CarbonImmutable::SUNDAY)->startOfDay()],
            default => [$dia, $dia],
        };
    }

    private static function antes(string $janela, CarbonImmutable $inicio): CarbonImmutable
    {
        return match ($janela) {
            'mes' => $inicio->subMonthNoOverflow(),
            'semana' => $inicio->subWeek(),
            default => $inicio->subDay(),
        };
    }
}
