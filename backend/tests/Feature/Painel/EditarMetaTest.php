<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Enums\Periodo;
use App\Http\Controllers\Painel\MetaController;
use App\Http\Requests\Painel\SalvarMetaRequest;
use App\Models\Meta;
use App\Models\Profissional;
use App\Policies\MetaPolicy;
use Inertia\Testing\AssertableInertia as Assert;

covers(MetaController::class, SalvarMetaRequest::class, MetaPolicy::class);

beforeEach(function () {
    $this->luan = Profissional::factory()->dono()->create(['nome' => 'Luan']);
    $this->dono = usuarioDaEquipe(Papel::Dono);
    // O dono que abre o painel não atende: assim o único cartão é o do Luan.
    $this->dono->profissional?->update(['faz_atendimento' => false]);
});

it('o dono muda a meta do barbeiro e o painel mostra o número novo na hora', function () {
    Meta::factory()->for($this->luan, 'profissional')->create(['periodo' => Periodo::Semanal, 'atendimentos' => 55]);

    $this->actingAs($this->dono)->get(route('dashboard'));

    $this->actingAs($this->dono)
        ->from(route('dashboard'))
        ->put(route('metas.salvar', $this->luan), ['atendimentos' => 60, 'periodo' => 'semanal'])
        ->assertRedirect(route('dashboard'))
        ->assertInertiaFlash('toast.message', 'Meta de Luan salva.');

    $this->actingAs($this->dono)->get(route('dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('podeEditarMeta', true)
            ->where('resumo.barbeiros.0.progresso.meta', 60)
            ->etc());
});

it('o dono define a meta da barbearia, na rota sem profissional', function () {
    $this->actingAs($this->dono)
        ->from(route('dashboard'))
        ->put(route('metas.salvar'), ['atendimentos' => 350, 'periodo' => 'mensal'])
        ->assertRedirect(route('dashboard'))
        ->assertInertiaFlash('toast.message', 'Meta da barbearia salva.');

    expect(Meta::query()->whereNull('profissional_id')->first()?->atendimentos)->toBe(350);
});

it('recusa meta vazia, zerada, alta demais ou de período que não existe', function (array $campos) {
    $this->actingAs($this->dono)
        ->from(route('dashboard'))
        ->put(route('metas.salvar', $this->luan), $campos)
        ->assertSessionHasErrors();

    expect(Meta::query()->count())->toBe(0);
})->with([
    'sem número' => [['periodo' => 'semanal']],
    'zero' => [['atendimentos' => 0, 'periodo' => 'semanal']],
    'texto' => [['atendimentos' => 'muitos', 'periodo' => 'semanal']],
    'alta demais' => [['atendimentos' => 1000, 'periodo' => 'semanal']],
    'sem período' => [['atendimentos' => 30]],
    'período inventado' => [['atendimentos' => 30, 'periodo' => 'diario']],
]);

it('barbeiro e atendente não mexem na meta', function (Papel $papel) {
    $this->actingAs(usuarioDaEquipe($papel))
        ->from(route('dashboard'))
        ->put(route('metas.salvar', $this->luan), ['atendimentos' => 5, 'periodo' => 'semanal'])
        ->assertForbidden();

    expect(Meta::query()->count())->toBe(0);
})->with([
    'barbeiro' => Papel::Barbeiro,
    'atendente' => Papel::Atendente,
]);

it('não mostra o lápis da meta para quem não é dono', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))
        ->get(route('dashboard'))
        ->assertInertia(fn (Assert $page) => $page->where('podeEditarMeta', false)->etc());
});
