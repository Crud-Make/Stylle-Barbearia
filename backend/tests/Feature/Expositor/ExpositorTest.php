<?php

declare(strict_types=1);

use App\Data\Expositor\SituacaoDoExpositorData;
use App\Data\Expositor\VenderDoExpositorData;
use App\Enums\FormaPagamento;
use App\Enums\Papel;
use App\Enums\TipoMovimentoExpositor;
use App\Http\Controllers\Expositor\AjusteController;
use App\Http\Controllers\Expositor\ExpositorController;
use App\Http\Controllers\Expositor\ReposicaoController;
use App\Http\Controllers\Expositor\VendaDoExpositorController;
use App\Http\Requests\Expositor\AjustarExpositorRequest;
use App\Http\Requests\Expositor\ReporExpositorRequest;
use App\Http\Requests\Expositor\VenderDoExpositorRequest;
use App\Models\Caixa;
use App\Models\MovimentoExpositor;
use App\Models\Produto;
use App\Models\User;
use App\Models\Venda;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

covers(
    ExpositorController::class,
    VendaDoExpositorController::class,
    ReposicaoController::class,
    AjusteController::class,
    VenderDoExpositorRequest::class,
    ReporExpositorRequest::class,
    AjustarExpositorRequest::class,
    VenderDoExpositorData::class,
    SituacaoDoExpositorData::class,
    MovimentoExpositor::class,
);

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-09-16 15:00:00', 'America/Sao_Paulo')));

it('mostra o expositor à equipe com as ações de cada papel e barra quem é de fora', function (?Papel $papel, int $status, bool $repor, bool $ajustar) {
    Produto::factory()->expositor()->create(['nome' => 'Uva', 'estoque' => 1]);
    $user = $papel === null ? User::factory()->create() : usuarioDaEquipe($papel);

    $resposta = $this->actingAs($user)->get(route('expositor.index'))->assertStatus($status);

    if ($status === 200) {
        $resposta->assertInertia(fn (Assert $page) => $page->component('expositor/index')
            ->where('expositor.precisamDeReposicao', 1)
            ->where('podeRepor', $repor)
            ->where('podeAjustar', $ajustar));
    }
})->with([
    'dono' => [Papel::Dono, 200, true, true],
    'atendente' => [Papel::Atendente, 200, true, false],
    'barbeiro' => [Papel::Barbeiro, 200, false, false],
    'fora da equipe' => [null, 403, false, false],
]);

it('vende bebida no caixa de hoje e recusa sem estoque', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    $caixa = Caixa::factory()->create(['data' => '2026-09-16']);
    $heineken = Produto::factory()->expositor()->create(['nome' => 'Heineken', 'preco' => '10.00', 'estoque' => 3]);

    $this->actingAs($atendente)->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page->has('bebidas', 1)->where('bebidas.0.nome', 'Heineken'));

    $this->actingAs($atendente)->post(route('caixa.vendas-expositor.store', $caixa), [
        'chave_idempotencia' => (string) Str::uuid(), 'produto_id' => $heineken->id, 'quantidade' => 2, 'forma_pagamento' => 'pix',
    ])->assertRedirect(route('caixa.index'));

    $this->actingAs($atendente)->from(route('caixa.index'))->post(route('caixa.vendas-expositor.store', $caixa), [
        'chave_idempotencia' => (string) Str::uuid(), 'produto_id' => $heineken->id, 'quantidade' => 2, 'forma_pagamento' => 'pix',
    ])->assertSessionHasErrors(['quantidade' => 'Sem estoque suficiente de Heineken (restam 1).']);

    expect($heineken->refresh()->estoque)->toBe(1)
        ->and(Venda::query()->sole())->valor_total->toBe('20.00')->forma_pagamento->toBe(FormaPagamento::Pix)
        ->and(MovimentoExpositor::query()->sole())->tipo->toBe(TipoMovimentoExpositor::Saida)->quantidade->toBe(2);
});

it('barra o barbeiro de vender e repor bebida', function () {
    $barbeiro = usuarioDaEquipe(Papel::Barbeiro);
    $caixa = Caixa::factory()->create(['data' => '2026-09-16']);
    $soda = Produto::factory()->expositor()->create(['estoque' => 5]);

    $this->actingAs($barbeiro)->post(route('caixa.vendas-expositor.store', $caixa), [
        'chave_idempotencia' => (string) Str::uuid(), 'produto_id' => $soda->id, 'quantidade' => 1, 'forma_pagamento' => 'pix',
    ])->assertForbidden();
    $this->actingAs($barbeiro)->post(route('expositor.reposicoes.store'), [
        'chave_idempotencia' => (string) Str::uuid(), 'itens' => [['produto_id' => $soda->id, 'quantidade' => 6]],
    ])->assertForbidden();
    $this->actingAs($barbeiro)->post(route('expositor.ajustes.store', $soda), ['estoque' => 0, 'motivo' => 'Sumiu'])->assertForbidden();

    expect($soda->refresh()->estoque)->toBe(5)->and(MovimentoExpositor::query()->count())->toBe(0);
});

it('deixa a atendente repor, mas só o dono ajustar', function () {
    $soda = Produto::factory()->expositor()->create(['nome' => 'Soda', 'estoque' => 2]);
    $atendente = usuarioDaEquipe(Papel::Atendente);

    $this->actingAs($atendente)->post(route('expositor.reposicoes.store'), [
        'chave_idempotencia' => (string) Str::uuid(), 'itens' => [['produto_id' => $soda->id, 'quantidade' => 6]],
    ])->assertRedirect(route('expositor.index'));
    $this->actingAs($atendente)->post(route('expositor.ajustes.store', $soda), ['estoque' => 0, 'motivo' => 'Sumiu'])->assertForbidden();
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->post(route('expositor.ajustes.store', $soda), ['estoque' => 7, 'motivo' => 'Contagem'])
        ->assertRedirect(route('expositor.index'));

    expect($soda->refresh()->estoque)->toBe(7);
});
