<?php

declare(strict_types=1);

use App\Data\Caixa\CaixaDoDiaData;
use App\Enums\CategoriaDespesa;
use App\Enums\FormaPagamento;
use App\Enums\Papel;
use App\Enums\Periodo;
use App\Http\Controllers\Caixa\CaixaController;
use App\Http\Controllers\Caixa\SaidaController;
use App\Http\Requests\Caixa\AbrirCaixaRequest;
use App\Http\Requests\Caixa\FecharCaixaRequest;
use App\Http\Requests\Caixa\RegistrarSaidaRequest;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Models\Despesa;
use App\Models\Profissional;
use App\Models\RegraComissao;
use App\Models\RegraComissaoFaixa;
use App\Models\User;
use App\Models\Venda;
use App\Policies\CaixaPolicy;
use App\Queries\Caixa\CaixaDoDiaQuery;
use App\Support\Dinheiro;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

covers(
    CaixaDoDiaQuery::class,
    CaixaDoDiaData::class,
    CaixaController::class,
    SaidaController::class,
    AbrirCaixaRequest::class,
    FecharCaixaRequest::class,
    RegistrarSaidaRequest::class,
    CaixaPolicy::class,
    Caixa::class,
    Dinheiro::class,
);

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-09-16 15:00:00', 'America/Sao_Paulo')));

it('abre, confere e fecha o caixa de hoje com a diferença do dinheiro', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);

    $this->actingAs($atendente)->post(route('caixa.abrir'), ['valor_abertura' => '100,00'])->assertRedirect(route('caixa.index'));

    Atendimento::factory()->create(['data' => '2026-09-16', 'valor' => '45.00', 'caixinha' => '5.00', 'forma_pagamento' => FormaPagamento::Dinheiro]);
    Atendimento::factory()->create(['data' => '2026-09-16', 'valor' => '30.00', 'caixinha' => '0.00', 'forma_pagamento' => FormaPagamento::Pix]);
    Atendimento::factory()->doPlano()->create(['data' => '2026-09-16']);
    Atendimento::factory()->create(['data' => '2026-09-15', 'valor' => '99.00', 'forma_pagamento' => FormaPagamento::Dinheiro]);
    Venda::factory()->create(['data' => '2026-09-16', 'valor_total' => '25.00', 'forma_pagamento' => FormaPagamento::Dinheiro]);

    $this->actingAs($atendente)->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('caixa/index')
            ->where('podeOperar', true)
            ->where('caixa.caixa.fechado', false)
            ->where('caixa.caixa.valorAberturaCentavos', 10000)
            ->where('caixa.atendimentos', 3)
            ->where('caixa.atendimentosDePlano', 1)
            ->where('caixa.totalCentavos', 10500)
            ->where('caixa.planoCentavos', 2500)
            ->where('caixa.dinheiroEsperadoCentavos', 17500)
            ->where('caixa.diferencaCentavos', null));

    $caixa = Caixa::query()->firstOrFail();
    $this->actingAs($atendente)->put(route('caixa.fechar', $caixa), ['valor_contado' => '170,00'])->assertRedirect(route('caixa.index'));

    $this->actingAs($atendente)->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('caixa.caixa.fechado', true)
            ->where('caixa.caixa.valorContadoCentavos', 17000)
            ->where('caixa.diferencaCentavos', -500));
});

it('mostra o caixa ainda não aberto e barra barbeiro de abrir e quem não é da equipe de ver', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page->where('caixa.caixa', null)->where('podeOperar', false));

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->post(route('caixa.abrir'), ['valor_abertura' => '10'])->assertForbidden();
    $this->actingAs(User::factory()->create())->get(route('caixa.index'))->assertForbidden();
});

it('recusa valor inválido e fechamento de caixa já fechado', function () {
    $dono = usuarioDaEquipe(Papel::Dono);

    $this->actingAs($dono)->post(route('caixa.abrir'), ['valor_abertura' => 'cem'])->assertSessionHasErrors('valor_abertura');

    $caixa = Caixa::factory()->fechado()->create();
    $this->actingAs($dono)->put(route('caixa.fechar', $caixa), ['valor_contado' => '10'])->assertForbidden();
});

it('registra saídas e desconta só as pagas em dinheiro do que deveria ter na gaveta', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    $neto = Profissional::factory()->create(['nome' => 'Neto']);
    $caixa = Caixa::factory()->create(['valor_abertura' => '100.00']);
    Atendimento::factory()->create(['data' => '2026-09-16', 'valor' => '200.00', 'caixinha' => '0.00', 'forma_pagamento' => FormaPagamento::Dinheiro]);

    $vale = ['chave_idempotencia' => '6f1c1f0e-8a0e-4f3e-9d53-2d8d4f5f3a01', 'descricao' => 'Vale', 'valor' => '50,00', 'categoria' => 'vale', 'forma_pagamento' => 'dinheiro', 'profissional_id' => $neto->id, 'descontar_da_comissao' => '1'];
    $this->actingAs($atendente)->post(route('caixa.saidas.store', $caixa), $vale)->assertRedirect(route('caixa.index'));
    $this->actingAs($atendente)->post(route('caixa.saidas.store', $caixa), $vale)->assertRedirect(route('caixa.index'));
    $this->actingAs($atendente)->post(route('caixa.saidas.store', $caixa), [
        'chave_idempotencia' => '6f1c1f0e-8a0e-4f3e-9d53-2d8d4f5f3a02', 'descricao' => 'Internet', 'valor' => '89,90', 'categoria' => 'contas', 'forma_pagamento' => 'pix',
    ])->assertRedirect(route('caixa.index'));

    expect(Despesa::query()->count())->toBe(2);

    DB::flushQueryLog();
    DB::enableQueryLog();
    $dia = app(CaixaDoDiaQuery::class)->handle(CarbonImmutable::parse('2026-09-16'));
    expect(count(DB::getQueryLog()))->toBeLessThanOrEqual(7) // caixa, entradas, vendas, saídas, fiados recebidos, atendimentos de hoje e comissões
        ->and($dia->saidas)->toHaveCount(2)
        ->and($dia->saidas[0]->profissional)->toBe('Neto')
        ->and($dia->saidas[1]->categoria)->toBe(CategoriaDespesa::Contas);

    $this->actingAs($atendente)->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('caixa.totalCentavos', 20000)
            ->where('caixa.totalSaidasCentavos', 13990)
            ->where('caixa.saidasEmDinheiroCentavos', 5000)
            ->where('caixa.saldoDoDiaCentavos', 6010)
            ->where('caixa.dinheiroEsperadoCentavos', 25000)
            ->has('profissionais', 3));
});

it('recusa saída de barbeiro, de caixa fechado e vale sem profissional', function () {
    $caixa = Caixa::factory()->create();
    $saida = ['chave_idempotencia' => '6f1c1f0e-8a0e-4f3e-9d53-2d8d4f5f3a03', 'descricao' => 'Luz', 'valor' => '120', 'categoria' => 'vale', 'forma_pagamento' => 'dinheiro'];

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->post(route('caixa.saidas.store', $caixa), $saida)->assertForbidden();
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->post(route('caixa.saidas.store', $caixa), $saida)->assertSessionHasErrors('profissional_id');
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->post(route('caixa.saidas.store', Caixa::factory()->fechado()->create(['data' => '2026-09-15'])), $saida)->assertForbidden();
});

it('recusa saída da atendente no caixa de ontem, do dono no mês passado e no caixa de hoje já fechado', function () {
    $dono = usuarioDaEquipe(Papel::Dono);
    $saida = ['chave_idempotencia' => '6f1c1f0e-8a0e-4f3e-9d53-2d8d4f5f3a04', 'descricao' => 'Luz', 'valor' => '120', 'categoria' => 'contas', 'forma_pagamento' => 'dinheiro'];

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->post(route('caixa.saidas.store', Caixa::factory()->create(['data' => '2026-09-15'])), $saida)->assertForbidden();
    $this->actingAs($dono)->post(route('caixa.saidas.store', Caixa::factory()->create(['data' => '2026-08-31'])), $saida)->assertForbidden();
    $this->actingAs($dono)->post(route('caixa.saidas.store', Caixa::factory()->fechado()->create()), $saida)->assertForbidden();

    expect(Despesa::query()->count())->toBe(0);
});

it('recusa valor zero ou ilegível e ignora profissional fora do vale', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    $caixa = Caixa::factory()->create();
    $saida = ['chave_idempotencia' => '6f1c1f0e-8a0e-4f3e-9d53-2d8d4f5f3a05', 'descricao' => 'Shampoo', 'categoria' => 'produtos', 'forma_pagamento' => 'pix'];

    $this->actingAs($atendente)->post(route('caixa.saidas.store', $caixa), [...$saida, 'valor' => '0,00'])->assertSessionHasErrors('valor');
    $this->actingAs($atendente)->post(route('caixa.saidas.store', $caixa), [...$saida, 'valor' => 'dez'])->assertSessionHasErrors('valor');
    expect(Despesa::query()->count())->toBe(0);

    $neto = Profissional::factory()->create();
    $this->actingAs($atendente)->post(route('caixa.saidas.store', $caixa), [...$saida, 'valor' => '1.234,56', 'profissional_id' => $neto->id, 'descontar_da_comissao' => '1'])
        ->assertRedirect(route('caixa.index'));

    expect(Despesa::query()->sole())
        ->valor->toBe('1234.56')
        ->profissional_id->toBeNull()
        ->descontar_da_comissao->toBeFalse();
});

it('mostra faturamento, ticket médio e lucro ao dono, com a comissão pela faixa de cada barbeiro', function () {
    $eduardo = Profissional::factory()->create(['nome' => 'Eduardo', 'papel' => Papel::Barbeiro]);
    RegraComissao::factory()->for($eduardo, 'profissional')->create(['periodo' => Periodo::Semanal]);
    RegraComissaoFaixa::factory()->create(['profissional_id' => $eduardo->id, 'a_partir_de' => 0, 'percentual' => '50.00']);
    RegraComissaoFaixa::factory()->create(['profissional_id' => $eduardo->id, 'a_partir_de' => 3, 'percentual' => '60.00']);
    $luan = Profissional::factory()->dono()->create(['nome' => 'Luan']);
    $dono = User::factory()->create();
    $luan->update(['user_id' => $dono->id]);
    $caixa = Caixa::factory()->create(['data' => '2026-09-16', 'aberto_por' => $dono->id]);

    // Segunda e terça: 2 atendimentos do Eduardo, que somados aos 2 de hoje passam da faixa de 3 (60%).
    Atendimento::factory()->for($eduardo, 'profissional')->create(['data' => '2026-09-14', 'valor' => '30.00', 'forma_pagamento' => FormaPagamento::Pix]);
    Atendimento::factory()->for($eduardo, 'profissional')->create(['data' => '2026-09-15', 'valor' => '30.00', 'forma_pagamento' => FormaPagamento::Pix]);
    Atendimento::factory()->for($eduardo, 'profissional')->create(['data' => '2026-09-16', 'valor' => '30.00', 'caixinha' => '10.00', 'forma_pagamento' => FormaPagamento::Pix]);
    Atendimento::factory()->for($eduardo, 'profissional')->create(['data' => '2026-09-16', 'valor' => '50.00', 'forma_pagamento' => FormaPagamento::Dinheiro]);
    Atendimento::factory()->for($luan, 'profissional')->create(['data' => '2026-09-16', 'valor' => '40.00', 'forma_pagamento' => FormaPagamento::Cartao]);
    Atendimento::factory()->for($eduardo, 'profissional')->doPlano()->create(['data' => '2026-09-16']);
    Venda::factory()->create(['data' => '2026-09-16', 'valor_total' => '25.00', 'comissao_valor' => '5.00', 'forma_pagamento' => FormaPagamento::Pix]);
    Despesa::factory()->create(['caixa_id' => $caixa->id, 'data' => '2026-09-16', 'valor' => '20.00', 'categoria' => CategoriaDespesa::Contas, 'forma_pagamento' => FormaPagamento::Pix]);

    // Faturamento: 30 + 50 + 40 + 25 (parte do plano) + 25 (venda) = 170. Atendimentos: 4. Ticket: 42,50.
    // Comissão: Eduardo (80 + 25 do plano) × 60% = 63 (5 atendimentos na semana ≥ 3) + venda 5 = 68.
    // Lucro, com a parte do plano do corte (docs/negocio.md, 08/10): 170 − 68 − 20 = 82.
    $this->actingAs($dono)->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('caixa.faturamentoCentavos', 17000)
            ->where('caixa.planoCentavos', 2500)
            ->where('caixa.ticketMedioCentavos', 4250)
            ->where('caixa.comissoesCentavos', 6800)
            ->where('caixa.lucroCentavos', 8200));

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('caixa.faturamentoCentavos', 17000)
            ->where('caixa.comissoesCentavos', null)
            ->where('caixa.lucroCentavos', null));
});

it('separa as bebidas do expositor das vendas da loja e conta as bebidas vendidas no dia', function () {
    Caixa::factory()->create(['data' => '2026-09-16']);
    Venda::factory()->doExpositor()->create(['data' => '2026-09-16', 'quantidade' => 2, 'valor_total' => '10.00', 'forma_pagamento' => FormaPagamento::Pix]);
    Venda::factory()->doExpositor()->create(['data' => '2026-09-16', 'quantidade' => 1, 'valor_total' => '5.00', 'forma_pagamento' => FormaPagamento::Dinheiro]);
    Venda::factory()->doExpositor()->create(['data' => '2026-09-15', 'quantidade' => 4, 'valor_total' => '20.00', 'forma_pagamento' => FormaPagamento::Pix]);
    Venda::factory()->create(['data' => '2026-09-16', 'quantidade' => 1, 'valor_total' => '25.00', 'forma_pagamento' => FormaPagamento::Pix]);

    $caixa = app(CaixaDoDiaQuery::class)->handle(CarbonImmutable::parse('2026-09-16'));
    $pix = collect($caixa->entradas)->firstWhere('forma', FormaPagamento::Pix->value);
    $dinheiro = collect($caixa->entradas)->firstWhere('forma', FormaPagamento::Dinheiro->value);

    expect($caixa->bebidasVendidas)->toBe(3)
        ->and([$pix->vendasCentavos, $pix->bebidasCentavos])->toBe([3500, 1000])
        ->and([$dinheiro->vendasCentavos, $dinheiro->bebidasCentavos])->toBe([500, 500])
        ->and($caixa->faturamentoCentavos)->toBe(4000);
});
