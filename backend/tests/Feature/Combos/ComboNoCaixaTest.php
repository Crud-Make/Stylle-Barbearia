<?php

declare(strict_types=1);

use App\Actions\Caixa\RegistrarAtendimento;
use App\Actions\Combos\UsarCombo;
use App\Enums\CategoriaServico;
use App\Enums\FormaPagamento;
use App\Enums\Papel;
use App\Http\Controllers\Combos\VendaDeComboController;
use App\Http\Requests\Caixa\AlterarAtendimentoRequest;
use App\Http\Requests\Caixa\RegistrarAtendimentoRequest;
use App\Http\Requests\Combos\VenderComboRequest;
use App\Models\Assinatura;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Models\Cliente;
use App\Models\Plano;
use App\Models\Profissional;
use App\Models\Servico;
use App\Queries\Caixa\CaixaDoDiaQuery;
use App\Queries\Combos\CombosAVendaQuery;
use App\Queries\Combos\CombosDosClientesQuery;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

covers(
    UsarCombo::class, RegistrarAtendimento::class, VendaDeComboController::class, VenderComboRequest::class, RegistrarAtendimentoRequest::class,
    AlterarAtendimentoRequest::class, CaixaDoDiaQuery::class, CombosAVendaQuery::class, CombosDosClientesQuery::class,
);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-18 10:00:00', 'America/Sao_Paulo'));
    $this->caixa = Caixa::factory()->create(['data' => '2026-09-18']);
    $this->eduardo = Profissional::factory()->create(['nome' => 'Eduardo', 'papel' => Papel::Barbeiro]);
    $this->cabelo = Servico::factory()->create(['nome' => 'Cabelo', 'preco' => '30.00']);
    $this->sobrancelha = Servico::factory()->create(['nome' => 'Sobrancelha', 'preco' => '10.00']);
    $this->pigmentacao = Servico::factory()->create(['nome' => 'Pigmentação', 'preco' => '30.00', 'categoria' => CategoriaServico::Extra]);
    // O combo vem da migration dos combos; o serviço Cabelo é deste teste.
    $this->master = Plano::query()->where('nome', 'Combo Master · Cabelo')->firstOrFail();
    $this->master->servicos()->attach($this->cabelo->id);
    $this->joao = Cliente::factory()->create(['nome' => 'João']);
});

/**
 * @return array<string, mixed>
 */
function atendimentoComCombo(array $campos = []): array
{
    return [
        'chave_idempotencia' => (string) Str::uuid(),
        'profissional_id' => test()->eduardo->id,
        'cliente_id' => test()->joao->id,
        'servicos' => [test()->cabelo->id],
        'valor' => '0',
        'forma_pagamento' => '',
        'assinatura_id' => Assinatura::query()->value('id'),
        ...$campos,
    ];
}

it('vende só os três planos no caixa, e o valor entra nas entradas do dia', function () {
    $dono = usuarioDaEquipe();
    $planoMaster = Plano::query()->where('nome', 'Plano Master')->firstOrFail();

    // Só Master, Premium e VIP à venda (08/10); os combos do Clube saíram.
    $this->actingAs($dono)->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('combos', fn ($combos) => collect($combos)->pluck('nome')->all() === ['Plano VIP', 'Plano Premium', 'Plano Master'])
            ->where('combos.0.precoCentavos', 10000));

    $venda = fn (Plano $plano) => [
        'chave_idempotencia' => (string) Str::uuid(), 'plano_id' => $plano->id, 'cliente_id' => $this->joao->id,
        'vendedor_id' => $this->eduardo->id, 'forma_pagamento' => 'pix',
    ];
    $this->actingAs($dono)->post(route('caixa.combos.store', $this->caixa), $venda($this->master))->assertSessionHasErrors('plano_id');
    $this->actingAs($dono)->post(route('caixa.combos.store', $this->caixa), $venda($planoMaster))
        ->assertRedirect(route('caixa.index'))->assertInertiaFlash('toast.message', 'Combo vendido para João.');

    $this->actingAs($dono)->get(route('caixa.index'))->assertInertia(fn (Assert $page) => $page->where('caixa.totalCentavos', 20000));
});

it('pede o cliente e o combo na venda', function () {
    $this->actingAs(usuarioDaEquipe())->post(route('caixa.combos.store', $this->caixa), ['chave_idempotencia' => (string) Str::uuid(), 'forma_pagamento' => 'pix', 'vendedor_id' => $this->eduardo->id])
        ->assertSessionHasErrors(['plano_id' => 'Escolha o combo.', 'cliente_id' => 'O combo fica no nome do cliente: escolha ou digite o nome.']);
});

it('usa o combo: cabelo e sobrancelha de graça, extra cobrado à parte, e desconta do saldo', function () {
    $combo = Assinatura::factory()->create(['plano_id' => $this->master->id, 'cliente_id' => $this->joao->id, 'fim' => null, 'valor_pago' => '100.00']);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->post(route('caixa.atendimentos.store', $this->caixa), atendimentoComCombo([
        'servicos' => [$this->cabelo->id, $this->sobrancelha->id, $this->pigmentacao->id],
        'valor' => '15,00',
        'forma_pagamento' => 'pix',
    ]))->assertSessionHasNoErrors();

    $atendimento = Atendimento::query()->sole();
    expect($atendimento->forma_pagamento)->toBe(FormaPagamento::Pix)
        ->and($atendimento->valor)->toBe('15.00')
        ->and($atendimento->servicos()->pluck('atendimento_servicos.preco', 'servicos.nome')->all())
        ->toEqual(['Cabelo' => '25.00', 'Sobrancelha' => '0.00', 'Pigmentação' => '15.00'])
        ->and($atendimento->valor_plano)->toBe('25.00')
        ->and($combo->usos()->count())->toBe(1)
        ->and($combo->refresh()->sobrancelha_atendimento_id)->toBe($atendimento->id);

    $this->actingAs(usuarioDaEquipe())->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page->where('caixa.atendimentosDeHoje.0.doCombo', true));
    $this->actingAs(usuarioDaEquipe())->put(route('caixa.atendimentos.update', [$this->caixa, $atendimento]), atendimentoComCombo())->assertForbidden();
});

it('só com o combo, o corte não tem forma de pagamento; a sobrancelha grátis é uma vez só', function () {
    $combo = Assinatura::factory()->create(['plano_id' => $this->master->id, 'cliente_id' => $this->joao->id, 'fim' => null, 'valor_pago' => '100.00']);
    $combo->update(['sobrancelha_atendimento_id' => Atendimento::factory()->create()->id]);

    $this->actingAs(usuarioDaEquipe())->post(route('caixa.atendimentos.store', $this->caixa), atendimentoComCombo([
        'servicos' => [$this->cabelo->id, $this->sobrancelha->id], 'valor' => '10', 'forma_pagamento' => 'dinheiro',
    ]))->assertSessionHasNoErrors();
    $this->actingAs(usuarioDaEquipe())->post(route('caixa.atendimentos.store', $this->caixa), atendimentoComCombo())->assertSessionHasNoErrors();

    $ultimo = Atendimento::query()->where('valor', '0.00')->where('cliente_id', $this->joao->id)->sole();
    expect($ultimo->forma_pagamento)->toBeNull()
        ->and(Atendimento::query()->where('valor', '10.00')->sole()->servicos()->pluck('atendimento_servicos.preco', 'servicos.nome')->all())
        ->toEqual(['Cabelo' => '25.00', 'Sobrancelha' => '10.00'])
        ->and($combo->usos()->count())->toBe(2);
});

it('recusa combo sem saldo, de outro cliente, sem o serviço do combo e resto sem forma de pagamento', function () {
    $combo = Assinatura::factory()->create(['plano_id' => $this->master->id, 'cliente_id' => $this->joao->id, 'fim' => null, 'valor_pago' => '100.00']);
    $post = fn (array $campos) => $this->actingAs(usuarioDaEquipe())->post(route('caixa.atendimentos.store', $this->caixa), atendimentoComCombo($campos));

    $post(['servicos' => [$this->pigmentacao->id], 'valor' => '0'])->assertSessionHasErrors(['servicos' => 'O Combo Master · Cabelo cobre só Cabelo.']);
    $post(['cliente_id' => Cliente::factory()->create()->id])->assertSessionHasErrors(['assinatura_id' => 'Esse plano não está disponível para este cliente (vencido ou sem atendimentos).']);
    $post(['servicos' => [$this->cabelo->id, $this->pigmentacao->id], 'valor' => '15'])->assertSessionHasErrors(['forma_pagamento' => 'Escolha como o cliente pagou o restante.']);

    $combo->usos()->createMany(array_fill(0, 4, ['data' => '2026-09-01']));
    $post([])->assertSessionHasErrors(['assinatura_id']);

    expect(Atendimento::query()->count())->toBe(0);
});

it('o saldo mostra só combo ativo: esgotado ou vencido não aparece', function () {
    $pedro = Cliente::factory()->create();
    Assinatura::factory()->create(['plano_id' => $this->master->id, 'cliente_id' => $pedro->id, 'inicio' => '2026-08-01', 'fim' => '2026-09-01']);
    $ativo = Assinatura::factory()->create(['plano_id' => $this->master->id, 'cliente_id' => $this->joao->id, 'fim' => null, 'valor_pago' => '100.00']);

    $combos = app(CombosDosClientesQuery::class)->handle([$pedro->id, $this->joao->id]);

    expect($combos)->toHaveKey($this->joao->id)->not->toHaveKey($pedro->id)
        ->and($combos[$this->joao->id]->assinaturaId)->toBe($ativo->id)
        ->and($combos[$this->joao->id]->servicoIds)->toBe([$this->cabelo->id])
        ->and($combos[$this->joao->id]->sobrancelhaDisponivel)->toBeTrue()
        ->and(app(CombosDosClientesQuery::class)->handle([]))->toBe([]);
});
