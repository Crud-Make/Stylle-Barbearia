<?php

declare(strict_types=1);

use App\Data\Financeiro\AcertoDoBarbeiroData;
use App\Data\Financeiro\ComparacaoDoMesData;
use App\Data\Financeiro\DiaDoFinanceiroData;
use App\Data\Financeiro\FechamentoDoMesData;
use App\Data\Financeiro\FinanceiroDoMesData;
use App\Data\Financeiro\SaidaPorCategoriaData;
use App\Enums\CategoriaDespesa;
use App\Enums\FormaPagamento;
use App\Enums\Papel;
use App\Enums\Periodo;
use App\Http\Controllers\Financeiro\FinanceiroController;
use App\Http\Middleware\SenhaDoFinanceiro;
use App\Http\Requests\Financeiro\FecharMesRequest;
use App\Http\Requests\Financeiro\VerFinanceiroRequest;
use App\Models\Assinatura;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Models\Despesa;
use App\Models\FechamentoMensal;
use App\Models\Profissional;
use App\Models\RegraComissao;
use App\Models\RegraComissaoFaixa;
use App\Models\User;
use App\Models\Venda;
use App\Policies\FechamentoMensalPolicy;
use App\Queries\Caixa\CaixaDoDiaQuery;
use App\Queries\Financeiro\AcertoDosBarbeirosQuery;
use App\Queries\Financeiro\DiasDoMesQuery;
use App\Queries\Financeiro\FinanceiroDoMesQuery;
use App\Queries\Financeiro\SalariosDoMesQuery;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

covers(
    FinanceiroController::class,
    VerFinanceiroRequest::class,
    FecharMesRequest::class,
    FechamentoMensalPolicy::class,
    FinanceiroDoMesQuery::class,
    DiasDoMesQuery::class,
    FinanceiroDoMesData::class,
    DiaDoFinanceiroData::class,
    FechamentoDoMesData::class,
    SaidaPorCategoriaData::class,
    ComparacaoDoMesData::class,
    FechamentoMensal::class,
    AcertoDosBarbeirosQuery::class,
    AcertoDoBarbeiroData::class,
    SalariosDoMesQuery::class,
);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 15:00:00', 'America/Sao_Paulo'));
    // Aqui se testam os números: o Financeiro já está liberado pela senha. A exigência da senha
    // está em FinanceiroComSenhaTest.
    $this->withSession([SenhaDoFinanceiro::LIBERADO => true]);
});

/**
 * O movimento de setembro/2026 com Eduardo na regra semanal (50% a partir de 0, 60% a partir de 3).
 *
 * Semana de 31/08 a 06/09: dois cortes em 31/08 (agosto) contam para a faixa, então o de 01/09 já é o
 * 3º (60%: 24) e o de 02/09 o 4º (60%: 18). Semana nova em 08/09: 50 × 50% = 25. Venda de 02/09 com
 * R$ 5 de comissão. Combo vendido em 08/09 (R$ 55); plano antigo da planilha não entra. Corte de plano
 * em 08/09 (R$ 25 da parte do plano).
 *
 * Setembro: serviços 120, caixinha 10, vendas 25, venda de planos 55, entradas 210, comissões 84,50,
 * saídas 20. Lucro 65,50: o plano conta R$ 25 pelo corte, não os R$ 55 da venda (docs/negocio.md, 08/10).
 */
function movimentoDeSetembro(User $dono): void
{
    $eduardo = Profissional::factory()->create(['nome' => 'Eduardo', 'papel' => Papel::Barbeiro]);
    RegraComissao::factory()->for($eduardo, 'profissional')->create(['periodo' => Periodo::Semanal]);
    RegraComissaoFaixa::factory()->create(['profissional_id' => $eduardo->id, 'a_partir_de' => 0, 'percentual' => '50.00']);
    RegraComissaoFaixa::factory()->create(['profissional_id' => $eduardo->id, 'a_partir_de' => 3, 'percentual' => '60.00']);
    $corte = fn (string $data, string $valor, ?FormaPagamento $forma, string $caixinha = '0.00') => Atendimento::factory()->for($eduardo, 'profissional')
        ->create(['data' => $data, 'valor' => $valor, 'caixinha' => $caixinha, 'forma_pagamento' => $forma]);

    $corte('2026-08-31', '30.00', FormaPagamento::Pix);
    $corte('2026-08-31', '30.00', FormaPagamento::Pix);
    $corte('2026-09-01', '40.00', FormaPagamento::Pix);
    $corte('2026-09-02', '30.00', FormaPagamento::Dinheiro, '10.00');
    $corte('2026-09-08', '50.00', FormaPagamento::Cartao);
    Atendimento::factory()->for($eduardo, 'profissional')->doPlano()->infantil()->create(['data' => '2026-09-08']);
    Venda::factory()->create(['data' => '2026-09-02', 'valor_total' => '25.00', 'comissao_valor' => '5.00', 'forma_pagamento' => FormaPagamento::Pix]);
    Assinatura::factory()->create(['inicio' => '2026-09-08', 'fim' => null, 'valor_pago' => '55.00', 'forma_pagamento' => FormaPagamento::Dinheiro, 'chave_idempotencia' => (string) Str::uuid()]);
    Assinatura::factory()->create(['inicio' => '2026-09-08', 'valor_pago' => '200.00']);

    $caixa = Caixa::factory()->fechado()->create(['data' => '2026-09-02', 'aberto_por' => $dono->id]);
    Despesa::factory()->create(['caixa_id' => $caixa->id, 'data' => '2026-09-02', 'valor' => '20.00', 'forma_pagamento' => FormaPagamento::Pix]);
    Caixa::factory()->create(['data' => '2026-09-08', 'aberto_por' => $dono->id]);
}

it('mostra ao dono o mês do dia 1 até hoje, com as contas do caixa e o relatório dia a dia', function () {
    $dono = usuarioDaEquipe();
    movimentoDeSetembro($dono);
    // Agosto até o dia 16, para comparar com setembro até hoje; o de 31/08 fica de fora.
    Atendimento::factory()->create(['data' => '2026-08-05', 'valor' => '70.00', 'caixinha' => '0.00', 'forma_pagamento' => FormaPagamento::Dinheiro]);

    $this->actingAs($dono)->get(route('financeiro.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('financeiro/index')
            ->where('verFinanceiro', true)
            ->where('financeiro.mes', '2026-09')
            ->where('financeiro.atendimentos', 4)
            ->where('financeiro.atendimentosInfantis', 1)
            ->where('financeiro.servicosCentavos', 12000)
            ->where('financeiro.caixinhaCentavos', 1000)
            ->where('financeiro.vendasCentavos', 2500)
            ->where('financeiro.vendaDePlanosCentavos', 5500)
            ->where('financeiro.planoCentavos', 2500)
            ->where('financeiro.entradasCentavos', 21000)
            ->where('financeiro.comissoesCentavos', 8450)
            ->where('financeiro.saidasCentavos', 2000)
            ->where('financeiro.lucroCentavos', 6550)
            ->where('financeiro.entradasPorForma.0', ['forma' => 'pix', 'servicosCentavos' => 4000, 'caixinhaCentavos' => 0, 'vendasCentavos' => 2500, 'totalCentavos' => 6500, 'fiadosRecebidosCentavos' => 0, 'bebidasCentavos' => 0])
            ->where('financeiro.entradasPorForma.1.totalCentavos', 9500)
            ->where('financeiro.entradasPorForma.2.totalCentavos', 5000)
            ->has('financeiro.dias', 16)
            ->where('financeiro.dias.0.data', '2026-09-01')
            ->where('financeiro.dias.1', [
                'data' => '2026-09-02', 'atendimentos' => 1, 'infantis' => 0, 'servicosCentavos' => 3000, 'caixinhaCentavos' => 1000, 'vendasCentavos' => 2500,
                'entradasCentavos' => 6500, 'comissoesCentavos' => 2300, 'saidasCentavos' => 2000, 'lucroCentavos' => 1200, 'caixa' => 'fechado',
                'planoCentavos' => 0, 'vendaDePlanosCentavos' => 0,
            ])
            ->where('financeiro.dias.2.caixa', null)
            ->where('financeiro.dias.15.data', '2026-09-16')
            ->where('financeiro.diasComCaixaAberto', ['2026-09-08'])
            ->where('financeiro.fechamento', null)
            ->where('financeiro.podeFechar', false)
            ->where('financeiro.saidasPorCategoria', [['categoria' => 'outros', 'totalCentavos' => 2000]])
            ->where('financeiro.mesAnterior', ['mes' => '2026-08', 'ateODia' => '2026-08-16', 'atendimentos' => 1, 'entradasCentavos' => 7000, 'lucroCentavos' => 7000])
            ->where('barbeiros', fn ($barbeiros) => collect($barbeiros)->firstWhere('nome', 'Eduardo')['faturadoCentavos'] === 14500));
});

it('soma nos dias o mesmo que o caixa de cada dia mostra', function () {
    movimentoDeSetembro(usuarioDaEquipe());
    $mes = app(FinanceiroDoMesQuery::class)->handle(CarbonImmutable::parse('2026-09-01', 'America/Sao_Paulo'));

    foreach ($mes->dias as $dia) {
        $caixa = app(CaixaDoDiaQuery::class)->handle(CarbonImmutable::parse($dia->data, 'America/Sao_Paulo'));

        expect([$dia->entradasCentavos, $dia->comissoesCentavos, $dia->saidasCentavos, $dia->lucroCentavos])
            ->toBe([$caixa->totalCentavos, $caixa->comissoesCentavos, $caixa->totalSaidasCentavos, $caixa->lucroCentavos], $dia->data);
    }
});

it('faz a conta final de cada barbeiro: comissões + caixinha − vales descontados', function () {
    $dono = usuarioDaEquipe();
    movimentoDeSetembro($dono);
    $eduardo = Profissional::query()->where('nome', 'Eduardo')->sole();
    Venda::factory()->create(['vendedor_id' => $eduardo->id, 'data' => '2026-09-03', 'valor_total' => '40.00', 'comissao_valor' => '10.00']);
    $vale = fn (string $data, bool $descontar) => Despesa::factory()->create([
        'profissional_id' => $eduardo->id, 'data' => $data, 'valor' => '30.00', 'categoria' => CategoriaDespesa::Vale, 'descontar_da_comissao' => $descontar,
    ]);
    $vale('2026-09-05', true);
    $vale('2026-09-06', false);
    $vale('2026-08-20', true);
    Venda::factory()->doExpositor()->create(['data' => '2026-09-03']);

    $this->actingAs($dono)->get(route('financeiro.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('acertos', 2)
            // Cortes: 24 + 18 + 37,50 (R$ 50 + R$ 25 do plano a 50%) = 79,50; produto 10; caixinha 10;
            // vale de setembro 30. Recebe 69,50.
            ->where('acertos.0', [
                'id' => $eduardo->id, 'nome' => 'Eduardo', 'atendimentos' => 4, 'servicosCentavos' => 14500,
                'comissaoServicosCentavos' => 7950, 'comissaoProdutosCentavos' => 1000, 'caixinhaCentavos' => 1000,
                'valesCentavos' => 3000, 'aReceberCentavos' => 6950, 'salarioCentavos' => 0,
            ])
            // Quem vendeu o produto de 02/09 recebe só a comissão da venda.
            ->where('acertos.1.aReceberCentavos', 500));
});

it('reparte entre os barbeiros as mesmas comissões do mês', function () {
    movimentoDeSetembro(usuarioDaEquipe());
    $mes = CarbonImmutable::parse('2026-09-01', 'America/Sao_Paulo');
    $acertos = app(AcertoDosBarbeirosQuery::class)->handle($mes);

    expect(array_sum(array_map(fn (AcertoDoBarbeiroData $a): int => $a->comissaoServicosCentavos + $a->comissaoProdutosCentavos, $acertos)))
        ->toBe(app(FinanceiroDoMesQuery::class)->handle($mes)->comissoesCentavos);
});

it('abre o mês anterior inteiro e troca mês futuro pelo de hoje', function () {
    $dono = usuarioDaEquipe();
    movimentoDeSetembro($dono);

    $this->actingAs($dono)->get(route('financeiro.index', ['mes' => '2026-08']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('financeiro.mes', '2026-08')
            ->has('financeiro.dias', 31)
            ->where('financeiro.atendimentos', 2)
            ->where('financeiro.comissoesCentavos', 3000)
            ->where('financeiro.podeFechar', true)
            ->where('financeiro.mesAnterior.ateODia', '2026-07-31')
            ->where('financeiro.saidasPorCategoria', []));

    $this->actingAs($dono)->get(route('financeiro.index', ['mes' => '2026-12']))
        ->assertInertia(fn (Assert $page) => $page->where('financeiro.mes', '2026-09'));
});

it('fecha o mês que terminou, grava os totais e não muda ao fechar de novo', function () {
    $dono = usuarioDaEquipe();
    $dono->update(['name' => 'Luan']);
    movimentoDeSetembro($dono);
    $this->travelTo(CarbonImmutable::parse('2026-10-01 09:12:00', 'America/Sao_Paulo'));

    $this->actingAs($dono)->post(route('financeiro.fechar'), ['mes' => '2026-09', 'observacao' => ' Conferido com a planilha. '])
        ->assertRedirect(route('financeiro.index', ['mes' => '2026-09']))
        ->assertInertiaFlash('toast.message', 'Mês fechado.');
    $this->actingAs($dono)->post(route('financeiro.fechar'), ['mes' => '2026-09', 'observacao' => 'De novo'])->assertRedirect();

    expect(FechamentoMensal::query()->sole())
        ->mes->toDateString()->toBe('2026-09-01')
        ->atendimentos->toBe(4)
        ->servicos->toBe('120.00')
        ->caixinha->toBe('10.00')
        ->vendas->toBe('25.00')
        ->entradas_pix->toBe('65.00')
        ->entradas_dinheiro->toBe('95.00')
        ->entradas_cartao->toBe('50.00')
        ->comissoes->toBe('84.50')
        ->saidas->toBe('20.00')
        ->lucro->toBe('65.50')
        ->observacao->toBe('Conferido com a planilha.')
        ->fechado_por->toBe($dono->id);

    $this->actingAs($dono)->get(route('financeiro.index', ['mes' => '2026-09']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('financeiro.podeFechar', false)
            ->where('financeiro.fechamento', [
                'fechadoPor' => 'Luan', 'fechadoEm' => '01/10/2026 09:12', 'observacao' => 'Conferido com a planilha.',
                'entradasCentavos' => 21000, 'lucroCentavos' => 6550,
            ]));
});

it('recusa fechar o mês que ainda não terminou, com as mensagens da tela', function () {
    $dono = usuarioDaEquipe();

    $this->actingAs($dono)->post(route('financeiro.fechar'), ['mes' => '2026-09'])
        ->assertSessionHasErrors(['mes' => 'O mês só fecha depois do último dia: no dia 1 do mês seguinte.']);
    $this->actingAs($dono)->post(route('financeiro.fechar'), ['mes' => ''])
        ->assertSessionHasErrors(['mes' => 'Escolha o mês.']);
    $this->actingAs($dono)->post(route('financeiro.fechar'), ['mes' => '2026-08', 'observacao' => str_repeat('a', 1001)])
        ->assertSessionHasErrors(['observacao']);

    expect(FechamentoMensal::query()->count())->toBe(0);
});

it('é só do dono: atendente e barbeiro não veem nem fecham, e o menu esconde', function (Papel $papel) {
    $user = usuarioDaEquipe($papel);

    $this->actingAs($user)->get(route('financeiro.index'))->assertForbidden();
    $this->actingAs($user)->post(route('financeiro.fechar'), ['mes' => '2026-08'])->assertForbidden();
    $this->actingAs($user)->get(route('dashboard'))
        ->assertInertia(fn (Assert $page) => $page->where('verFinanceiro', false));

    expect(FechamentoMensal::query()->count())->toBe(0);
})->with([Papel::Atendente, Papel::Barbeiro]);

it('soma o salário fixo no acerto de quem tem e tira do lucro do mês', function () {
    $dono = usuarioDaEquipe();
    movimentoDeSetembro($dono);
    $semSalario = app(FinanceiroDoMesQuery::class)->handle(CarbonImmutable::parse('2026-09-01', 'America/Sao_Paulo'));
    $ariele = Profissional::factory()->atendente()->comSalario('600.00')->create(['nome' => 'Ariele', 'criado_em' => '2026-09-10 12:00:00']);
    Profissional::factory()->atendente()->comSalario('900.00')->inativo()->create(['nome' => 'Saiu']);

    $this->actingAs($dono)->get(route('financeiro.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('acertos', fn ($acertos) => collect($acertos)->firstWhere('nome', 'Ariele') === [
                'id' => $ariele->id, 'nome' => 'Ariele', 'atendimentos' => 0, 'servicosCentavos' => 0,
                'comissaoServicosCentavos' => 0, 'comissaoProdutosCentavos' => 0, 'caixinhaCentavos' => 0,
                'valesCentavos' => 0, 'aReceberCentavos' => 60000, 'salarioCentavos' => 60000,
            ] && collect($acertos)->firstWhere('nome', 'Saiu') === null)
            ->where('financeiro.salariosCentavos', 60000)
            ->where('financeiro.lucroCentavos', $semSalario->lucroCentavos - 60000)
            ->where('financeiro.comissoesCentavos', $semSalario->comissoesCentavos));
});

it('não cobra salário de mês antes de a pessoa entrar na equipe', function () {
    Profissional::factory()->atendente()->comSalario('600.00')->create(['criado_em' => '2026-09-10 12:00:00']);

    expect(app(SalariosDoMesQuery::class)->handle(CarbonImmutable::parse('2026-08-01', 'America/Sao_Paulo')))->toBe(0)
        ->and(app(SalariosDoMesQuery::class)->handle(CarbonImmutable::parse('2026-09-01', 'America/Sao_Paulo')))->toBe(60000);
});
