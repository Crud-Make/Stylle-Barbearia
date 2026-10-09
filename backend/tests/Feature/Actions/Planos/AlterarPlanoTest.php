<?php

declare(strict_types=1);

use App\Actions\Planos\AlterarPlano;
use App\Enums\Papel;
use App\Http\Controllers\Planos\PlanoAVendaController;
use App\Http\Requests\Planos\AlterarPlanoRequest;
use App\Models\Assinatura;
use App\Models\Plano;
use App\Policies\PlanoPolicy;
use App\Queries\Planos\PlanosAVendaQuery;
use Inertia\Testing\AssertableInertia as Assert;

covers(AlterarPlano::class, AlterarPlanoRequest::class, PlanoAVendaController::class, PlanoPolicy::class, PlanosAVendaQuery::class);

it('os três planos valem por atendimento: Master R$ 50, Premium R$ 55 e VIP R$ 100', function () {
    $planos = collect(app(PlanosAVendaQuery::class)->handle())->keyBy('nome');

    expect($planos->keys()->all())->toBe(['Plano VIP', 'Plano Premium', 'Plano Master'])
        ->and(intdiv($planos['Plano Master']->precoCentavos, $planos['Plano Master']->atendimentos))->toBe(5000)
        ->and(intdiv($planos['Plano Premium']->precoCentavos, $planos['Plano Premium']->atendimentos))->toBe(5500)
        ->and(intdiv($planos['Plano VIP']->precoCentavos, $planos['Plano VIP']->atendimentos))->toBe(10000);
});

it('o dono muda preço, atendimentos e prazo; quem já comprou segue com o que pagou', function () {
    $master = Plano::query()->where('nome', 'Plano Master')->firstOrFail();
    $antiga = Assinatura::factory()->create(['plano_id' => $master->id, 'valor_pago' => '200.00']);

    $this->actingAs(usuarioDaEquipe())->put(route('planos.valores', $master), ['preco' => '240,00', 'atendimentos' => '4', 'validade_dias' => '30'])
        ->assertRedirect(route('planos.index'))->assertInertiaFlash('toast.message', 'Plano Master atualizado.');

    expect($master->refresh()->preco)->toBe('240.00')->and($master->validade_dias)->toBe(30)
        ->and($antiga->valorPorAtendimento($master->quantidade_usos))->toBe('50.00');
    $this->actingAs(usuarioDaEquipe())->get(route('planos.index'))
        ->assertInertia(fn (Assert $page) => $page->has('planosAVenda', 3));
});

it('plano sem preço não se vende e só o dono edita', function () {
    $master = Plano::query()->where('nome', 'Plano Master')->firstOrFail();

    $this->actingAs(usuarioDaEquipe())->put(route('planos.valores', $master), ['preco' => '0', 'atendimentos' => '0', 'validade_dias' => '60'])
        ->assertSessionHasErrors(['preco' => 'Plano sem preço cadastrado.', 'atendimentos' => 'O plano dá pelo menos 1 atendimento.']);
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->put(route('planos.valores', $master), ['preco' => '1', 'atendimentos' => '1', 'validade_dias' => '1'])
        ->assertForbidden();
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->get(route('planos.index'))
        ->assertInertia(fn (Assert $page) => $page->where('planosAVenda', null));
});
