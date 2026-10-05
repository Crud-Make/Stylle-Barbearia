<?php

declare(strict_types=1);

namespace App\Data\MeuPainel;

use App\Data\Painel\ProgressoDaMetaData;
use Spatie\LaravelData\Data;

/**
 * Tudo o que o barbeiro vê no Meu painel, só dele: a produção do período e a do período anterior,
 * o ganho do mês, a faixa de comissão, a meta, os atendimentos e a agenda de hoje.
 */
final class MeuPainelData extends Data
{
    /**
     * @param  list<MeuAtendimentoData>  $atendimentos
     * @param  list<HorarioDeHojeData>  $agendaDeHoje
     */
    public function __construct(
        public BarbeiroDoMeuPainelData $barbeiro,
        public ProducaoDoPeriodoData $producao,
        public ProducaoDoPeriodoData $anterior,
        public GanhoDoMesData $ganho,
        public ?FaixaDeComissaoData $faixa,
        public ?ProgressoDaMetaData $meta,
        public array $atendimentos,
        public array $agendaDeHoje,
    ) {}
}
