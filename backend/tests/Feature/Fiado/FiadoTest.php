<?php

declare(strict_types=1);

use App\Enums\FormaPagamento;
use App\Enums\Papel;
use App\Http\Controllers\Fiado\FiadoController;
use App\Http\Controllers\Fiado\RecebimentoDeFiadoController;
use App\Http\Requests\Fiado\ReceberFiadoRequest;
use App\Models\Caixa;
use App\Models\Cliente;
use App\Models\Fiado;
use App\Policies\FiadoPolicy;
use App\Queries\Fiado\FiadosQuery;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

covers(FiadoController::class, RecebimentoDeFiadoController::class, ReceberFiadoRequest::class, FiadoPolicy::class, FiadosQuery::class);

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-09-29 10:00:00', 'America/Sao_Paulo')));

it('mostra quem deve, do mais antigo ao mais novo, com o total e os recebidos do mês', function () {
    $dono = usuarioDaEquipe(Papel::Dono);
    Fiado::factory()->create(['cliente_id' => Cliente::factory()->create(['nome' => 'João', 'telefone' => '+5561999998888'])->id, 'data' => '2026-09-26', 'valor' => '30.00', 'descricao' => 'Atendimento com Eduardo']);
    $maria = Cliente::factory()->create(['nome' => 'Maria']);
    Fiado::factory()->create(['cliente_id' => $maria->id, 'data' => '2026-08-10', 'valor' => '45.50']);
    Fiado::factory()->create(['cliente_id' => $maria->id, 'data' => '2026-09-01', 'valor' => '10.00']);
    Fiado::factory()->create(['data' => '2026-09-02', 'valor' => '25.00', 'quitado_em' => '2026-09-20', 'forma_pagamento_quitacao' => FormaPagamento::Dinheiro]);
    Fiado::factory()->create(['data' => '2026-07-02', 'valor' => '99.00', 'quitado_em' => '2026-08-20', 'forma_pagamento_quitacao' => FormaPagamento::Pix]);

    $this->actingAs($dono)->get(route('fiado.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('fiado/index')
            ->where('fiados.totalEmAbertoCentavos', 8550)
            ->where('fiados.clientesDevendo', 2)
            ->has('fiados.emAberto', 3)
            ->where('fiados.emAberto.0.cliente', 'Maria')
            ->where('fiados.emAberto.0.valorCentavos', 4550)
            ->where('fiados.emAberto.0.diasEmAberto', 50)
            ->where('fiados.emAberto.2.cliente', 'João')
            ->where('fiados.emAberto.2.telefone', '+5561999998888')
            ->where('fiados.emAberto.2.descricao', 'Atendimento com Eduardo')
            ->has('fiados.recebidosNoMes', 1)
            ->where('fiados.recebidosNoMes.0.valorCentavos', 2500)
            ->where('fiados.recebidosNoMes.0.forma', 'dinheiro')
            ->where('fiados.totalRecebidoNoMesCentavos', 2500)
            ->where('podeReceber', false));
});

it('deixa receber quando o caixa de hoje está aberto', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    Caixa::factory()->create(['data' => '2026-09-29', 'aberto_por' => $atendente->id]);

    $this->actingAs($atendente)->get(route('fiado.index'))
        ->assertInertia(fn (Assert $page) => $page->where('podeReceber', true));
});

it('registra o recebido e volta para a lista com o aviso', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    Caixa::factory()->create(['data' => '2026-09-29', 'aberto_por' => $atendente->id]);
    $fiado = Fiado::factory()->create(['valor' => '30.00']);

    $this->actingAs($atendente)->post(route('fiado.receber', $fiado), ['forma_pagamento' => 'pix'])
        ->assertRedirect(route('fiado.index'))
        ->assertInertiaFlash('toast.message', 'Fiado recebido: R$ 30,00 no Pix.');

    expect($fiado->refresh()->estaQuitado())->toBeTrue();
});

it('mostra o motivo quando não dá para receber', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    $fiado = Fiado::factory()->create();

    $this->actingAs($atendente)->from(route('fiado.index'))->post(route('fiado.receber', $fiado), ['forma_pagamento' => 'pix'])
        ->assertRedirect(route('fiado.index'))
        ->assertSessionHasErrors(['fiado' => 'Abra o caixa de hoje para receber o fiado.']);
});

it('recebe só em Pix, Dinheiro ou Cartão', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    Caixa::factory()->create(['data' => '2026-09-29', 'aberto_por' => $atendente->id]);
    $fiado = Fiado::factory()->create();

    $this->actingAs($atendente)->post(route('fiado.receber', $fiado), ['forma_pagamento' => 'fiado'])
        ->assertSessionHasErrors(['forma_pagamento' => 'Escolha como o cliente pagou: Pix, Dinheiro ou Cartão.']);
    $this->actingAs($atendente)->post(route('fiado.receber', $fiado), [])
        ->assertSessionHasErrors(['forma_pagamento' => 'Escolha como o cliente pagou: Pix, Dinheiro ou Cartão.']);
});

it('não deixa o barbeiro ver nem receber fiado', function () {
    $barbeiro = usuarioDaEquipe(Papel::Barbeiro);
    $fiado = Fiado::factory()->create();

    $this->actingAs($barbeiro)->get(route('fiado.index'))->assertForbidden();
    $this->actingAs($barbeiro)->post(route('fiado.receber', $fiado), ['forma_pagamento' => 'pix'])->assertForbidden();

    expect($fiado->refresh()->estaQuitado())->toBeFalse();
});
