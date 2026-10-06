<?php

declare(strict_types=1);

use App\Data\Financeiro\AcertoDoBarbeiroData;
use App\Data\MeuPainel\GanhoDoDiaData;
use App\Data\MeuPainel\GanhoDoMesData;
use App\Enums\Periodo;
use App\Models\Atendimento;
use App\Models\Despesa;
use App\Models\Profissional;
use App\Models\RegraComissao;
use App\Models\RegraComissaoFaixa;
use App\Models\Venda;
use App\Queries\Financeiro\AcertoDosBarbeirosQuery;
use App\Queries\MeuPainel\GanhoDoMesDoBarbeiroQuery;
use Carbon\CarbonImmutable;

covers(GanhoDoMesDoBarbeiroQuery::class, GanhoDoMesData::class, GanhoDoDiaData::class);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-10-20 18:00', 'America/Sao_Paulo'));
    $this->outubro = CarbonImmutable::parse('2026-10-01', 'America/Sao_Paulo');
});

/**
 * Regra semanal 40% até 2 atendimentos e 60% a partir de 3: o dia em que a semana passa de 2 já
 * conta inteiro a 60%, como no acerto (a faixa é a alcançada no fim do dia).
 */
it('bate com o acerto do Financeiro, inclusive quando a faixa sobe no meio do mês', function () {
    $neto = Profissional::factory()->comSalario('300.00')->create();
    RegraComissao::factory()->create(['profissional_id' => $neto->id, 'periodo' => Periodo::Semanal]);
    RegraComissaoFaixa::factory()->create(['profissional_id' => $neto->id, 'a_partir_de' => 0, 'percentual' => '40.00']);
    RegraComissaoFaixa::factory()->create(['profissional_id' => $neto->id, 'a_partir_de' => 3, 'percentual' => '60.00']);

    // Semana de 28/09 a 04/10: 2 em setembro já contam para a faixa de quinta 01/10.
    foreach (['2026-09-28', '2026-09-29', '2026-10-01', '2026-10-01', '2026-10-06', '2026-10-13', '2026-10-14', '2026-10-15'] as $data) {
        Atendimento::factory()->for($neto)->create(['data' => $data, 'valor' => '30.00', 'caixinha' => '2.00']);
    }
    Atendimento::factory()->for($neto)->doPlano()->create(['data' => '2026-10-06']);
    Venda::factory()->create(['vendedor_id' => $neto->id, 'data' => '2026-10-13', 'comissao_valor' => '7.50']);
    Despesa::factory()->create(['profissional_id' => $neto->id, 'descontar_da_comissao' => true, 'data' => '2026-10-14', 'valor' => '15.00']);
    Despesa::factory()->create(['profissional_id' => $neto->id, 'descontar_da_comissao' => false, 'data' => '2026-10-14', 'valor' => '99.00']);

    $ganho = app(GanhoDoMesDoBarbeiroQuery::class)->handle($neto->id, $this->outubro);
    $acerto = collect(app(AcertoDosBarbeirosQuery::class)->handle($this->outubro))
        ->first(fn (AcertoDoBarbeiroData $a): bool => $a->id === $neto->id);

    expect($ganho->totalCentavos)->toBe($acerto->aReceberCentavos)
        ->and($ganho->comissaoServicosCentavos)->toBe($acerto->comissaoServicosCentavos)
        ->and($ganho->salarioCentavos)->toBe(30000)
        ->and($ganho->dias)->toHaveCount(20)
        // Quinta 01/10: 2 cortes já com a semana em 4 → 60% de R$ 60 + R$ 4 de caixinha.
        ->and($ganho->dias[0]->acumuladoCentavos)->toBe(4000)
        // O último dia soma tudo, menos o salário, que é do mês e não de um dia.
        ->and($ganho->dias[19]->acumuladoCentavos)->toBe($acerto->aReceberCentavos - 30000);
});

it('devolve zero para quem não teve movimento e compara com o mês passado até o último dia dele', function () {
    $kaio = Profissional::factory()->create();
    Atendimento::factory()->for($kaio)->create(['data' => '2026-09-30', 'valor' => '30.00']);
    RegraComissao::factory()->mensal()->create(['profissional_id' => $kaio->id]);
    RegraComissaoFaixa::factory()->create(['profissional_id' => $kaio->id, 'a_partir_de' => 0, 'percentual' => '50.00']);

    $ganho = app(GanhoDoMesDoBarbeiroQuery::class)->handle($kaio->id, $this->outubro->setDate(2026, 10, 1));

    expect($ganho->totalCentavos)->toBe(0)
        ->and($ganho->dias[0]->acumuladoCentavos)->toBe(0)
        ->and($ganho->dias[0]->mesPassadoCentavos)->toBe(0);

    $agosto = app(GanhoDoMesDoBarbeiroQuery::class)->handle($kaio->id, CarbonImmutable::parse('2026-08-01', 'America/Sao_Paulo'));
    expect($agosto->dias)->toHaveCount(31)
        ->and($agosto->dias[30]->mesPassadoCentavos)->toBe(0);

    $this->travelTo(CarbonImmutable::parse('2026-10-31 12:00', 'America/Sao_Paulo'));
    $fimDeOutubro = app(GanhoDoMesDoBarbeiroQuery::class)->handle($kaio->id, $this->outubro);
    // Setembro tem 30 dias: o dia 31 compara com o mês passado inteiro.
    expect($fimDeOutubro->dias[30]->mesPassadoCentavos)->toBe(1500);
});
