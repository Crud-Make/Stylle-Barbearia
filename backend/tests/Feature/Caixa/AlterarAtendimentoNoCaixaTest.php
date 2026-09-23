<?php

declare(strict_types=1);

use App\Enums\FormaPagamento;
use App\Enums\Papel;
use App\Http\Controllers\Caixa\AtendimentoController;
use App\Http\Requests\Caixa\AlterarAtendimentoRequest;
use App\Http\Requests\Caixa\RegistrarAtendimentoRequest;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Models\Cliente;
use App\Models\Profissional;
use App\Models\Servico;
use App\Queries\Caixa\CaixaDoDiaQuery;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

covers(AtendimentoController::class, AlterarAtendimentoRequest::class, RegistrarAtendimentoRequest::class, CaixaDoDiaQuery::class);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-18 10:40:00', 'America/Sao_Paulo'));
    $this->caixa = Caixa::factory()->create(['data' => '2026-09-18']);
    $this->eduardo = Profissional::factory()->create(['nome' => 'Eduardo', 'papel' => Papel::Barbeiro]);
    $this->corte = Servico::factory()->create(['nome' => 'Cabelo', 'preco' => '30.00']);
    $this->barba = Servico::factory()->create(['nome' => 'Barba', 'preco' => '15.00']);
    $this->atendimento = Atendimento::factory()->create([
        'data' => '2026-09-18', 'profissional_id' => $this->eduardo->id, 'valor' => '30.00',
        'forma_pagamento' => FormaPagamento::Pix, 'caixinha' => '0.00',
    ]);
    $this->atendimento->servicos()->attach($this->corte->id, ['preco' => '30.00']);
});

/**
 * @return array<string, mixed>
 */
function correcao(array $campos = []): array
{
    return [
        'profissional_id' => test()->eduardo->id,
        'servicos' => [test()->corte->id, test()->barba->id],
        'valor' => '45,00',
        'forma_pagamento' => 'pix',
        'caixinha' => '',
        'cliente_id' => '',
        'cliente_novo' => '',
        ...$campos,
    ];
}

it('altera pela canetinha, recalcula o caixa e mostra quem alterou', function () {
    $ariele = usuarioDaEquipe(Papel::Atendente);
    $ariele->update(['name' => 'Ariele']);

    $this->actingAs($ariele)
        ->put(route('caixa.atendimentos.update', [$this->caixa, $this->atendimento]), correcao())
        ->assertRedirect(route('caixa.index'))
        ->assertInertiaFlash('toast.message', 'Atendimento alterado.');

    $this->actingAs($ariele)->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('caixa.totalCentavos', 4500)
            ->where('caixa.atendimentosDeHoje.0.valorCentavos', 4500)
            ->where('caixa.atendimentosDeHoje.0.servicos', 'Barba + Cabelo')
            ->where('caixa.atendimentosDeHoje.0.profissionalId', $this->eduardo->id)
            ->where('caixa.atendimentosDeHoje.0.servicoIds', fn ($ids) => collect($ids)->sort()->values()->all() === collect([$this->corte->id, $this->barba->id])->sort()->values()->all())
            ->where('caixa.atendimentosDeHoje.0.alteradoPor', 'Ariele')
            ->where('caixa.atendimentosDeHoje.0.alteradoEm', '10:40'));
});

it('valida a alteração como o lançamento', function () {
    $this->actingAs(usuarioDaEquipe())
        ->put(route('caixa.atendimentos.update', [$this->caixa, $this->atendimento]), correcao(['servicos' => [], 'valor' => 'abc']))
        ->assertSessionHasErrors(['servicos' => 'Escolha pelo menos um serviço.', 'valor']);

    expect($this->atendimento->refresh()->valor)->toBe('30.00');
});

it('não altera com o caixa fechado, por barbeiro, corte de plano nem atendimento de outro dia', function () {
    $dono = usuarioDaEquipe();
    $rota = fn (Atendimento $a) => route('caixa.atendimentos.update', [$this->caixa, $a]);

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->put($rota($this->atendimento), correcao())->assertForbidden();

    $plano = Atendimento::factory()->doPlano()->create(['data' => '2026-09-18']);
    $this->actingAs($dono)->put($rota($plano), correcao())->assertForbidden();

    $ontem = Atendimento::factory()->create(['data' => '2026-09-17', 'forma_pagamento' => FormaPagamento::Pix]);
    $this->actingAs($dono)->put($rota($ontem), correcao())->assertForbidden();

    $this->caixa->update(['fechado_em' => now(), 'fechado_por' => $dono->id, 'valor_contado' => '0.00']);
    $this->actingAs($dono)->put($rota($this->atendimento), correcao())->assertForbidden();

    expect($this->atendimento->refresh()->valor)->toBe('30.00');
});

it('lança com o nome de um cliente sem cadastro e cria o cadastro', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))
        ->post(route('caixa.atendimentos.store', $this->caixa), [
            ...correcao(['cliente_novo' => 'Rikelme']),
            'chave_idempotencia' => (string) Str::uuid(),
        ])
        ->assertSessionHasNoErrors();

    $rikelme = Cliente::query()->where('nome', 'Rikelme')->firstOrFail();
    expect(Atendimento::query()->where('cliente_id', $rikelme->id)->exists())->toBeTrue();
});

it('lança cliente novo com o WhatsApp, separado de outro com o mesmo nome', function () {
    $outro = Cliente::factory()->create(['nome' => 'Rikelme', 'telefone' => '+5561999998888']);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))
        ->post(route('caixa.atendimentos.store', $this->caixa), [
            ...correcao(['cliente_novo' => 'Rikelme', 'cliente_novo_telefone' => '(61) 99812-3344']),
            'chave_idempotencia' => (string) Str::uuid(),
        ])
        ->assertSessionHasNoErrors();

    $novo = Cliente::query()->where('telefone', '+5561998123344')->firstOrFail();
    expect($novo->id)->not->toBe($outro->id)
        ->and($novo->nome)->toBe('Rikelme')
        ->and(Atendimento::query()->where('cliente_id', $novo->id)->exists())->toBeTrue();
});

it('recusa cliente novo com o WhatsApp de quem já é cliente', function () {
    Cliente::factory()->create(['telefone' => '+5561999998888']);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))
        ->post(route('caixa.atendimentos.store', $this->caixa), [
            ...correcao(['cliente_novo' => 'Rikelme', 'cliente_novo_telefone' => '061 99999-8888']),
            'chave_idempotencia' => (string) Str::uuid(),
        ])
        ->assertSessionHasErrors(['cliente_novo_telefone' => 'Este telefone já é de outro cliente: escolha ele na busca.']);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))
        ->post(route('caixa.atendimentos.store', $this->caixa), [
            ...correcao(['cliente_novo' => 'Rikelme', 'cliente_novo_telefone' => '9999']),
            'chave_idempotencia' => (string) Str::uuid(),
        ])
        ->assertSessionHasErrors(['cliente_novo_telefone' => 'Informe o telefone com DDD, como (61) 99999-8888.']);
});

it('marca o atendimento como infantil ao lançar e desmarca pela canetinha', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);

    $this->actingAs($atendente)
        ->post(route('caixa.atendimentos.store', $this->caixa), [...correcao(['infantil' => '1']), 'chave_idempotencia' => (string) Str::uuid()])
        ->assertSessionHasNoErrors();
    $infantil = Atendimento::query()->where('infantil', true)->sole();

    $this->actingAs($atendente)->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('caixa.atendimentosDeHoje', fn ($lista) => collect($lista)->firstWhere('id', $infantil->id)['infantil'] === true)
            ->where('graficos.infantis', 1));

    $this->actingAs($atendente)
        ->put(route('caixa.atendimentos.update', [$this->caixa, $infantil]), correcao())
        ->assertSessionHasNoErrors();

    expect($infantil->refresh()->infantil)->toBeFalse()
        ->and($this->atendimento->refresh()->infantil)->toBeFalse();
});
