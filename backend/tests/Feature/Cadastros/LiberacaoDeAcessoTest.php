<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Controllers\Cadastros\AguardandoLiberacaoController;
use App\Http\Controllers\Cadastros\PedidoDeAcessoController;
use App\Http\Requests\Cadastros\LiberarAcessoRequest;
use App\Http\Requests\Cadastros\RecusarAcessoRequest;
use App\Models\Caixa;
use App\Models\Profissional;
use App\Models\User;
use App\Policies\UserPolicy;
use App\Queries\Cadastros\PedidosDeAcessoQuery;
use Illuminate\Support\Carbon;
use Inertia\Testing\AssertableInertia as Assert;

covers(
    PedidoDeAcessoController::class,
    AguardandoLiberacaoController::class,
    LiberarAcessoRequest::class,
    RecusarAcessoRequest::class,
    UserPolicy::class,
    PedidosDeAcessoQuery::class,
);

it('manda para a espera quem entra sem ter sido liberado', function () {
    $conta = User::factory()->create(['name' => 'Eduardo Silva', 'email' => 'eduardo@example.com']);

    $this->actingAs($conta)->get(route('dashboard'))->assertRedirect(route('acesso.aguardando'));

    $this->actingAs($conta)->get(route('acesso.aguardando'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/aguardando-liberacao')
            ->where('nome', 'Eduardo Silva')
            ->where('email', 'eduardo@example.com')
            ->where('desativado', false));
});

it('leva ao painel quem já foi liberado e abre a espera', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))
        ->get(route('acesso.aguardando'))
        ->assertRedirect(route('dashboard'));
});

it('mostra ao dono os pedidos, os profissionais sem conta e o e-mail de quem tem acesso', function () {
    Carbon::setTestNow('2026-09-18 10:12:00');
    $dono = usuarioDaEquipe();
    $dono->update(['email' => 'luan@example.com']);
    $dono->profissional?->update(['nome' => 'Luan']);
    Profissional::factory()->create(['nome' => 'Neto']);
    $eduardo = Profissional::factory()->create(['nome' => 'Eduardo']);
    Profissional::factory()->create(['nome' => 'Kevi', 'ativo' => false]);
    $conta = User::factory()->create(['name' => 'eduardo silva', 'email' => 'eduardo@example.com']);

    $this->actingAs($dono)->get(route('profissionais.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('pedidosDeAcesso', 1)
            ->where('acesso.pedidos.0.id', $conta->id)
            ->where('acesso.pedidos.0.nome', 'eduardo silva')
            ->where('acesso.pedidos.0.email', 'eduardo@example.com')
            ->where('acesso.pedidos.0.sugestao_id', $eduardo->id)
            ->has('acesso.sem_conta', 2)
            ->where('acesso.sem_conta.0.nome', 'Eduardo')
            ->where('acesso.sem_conta.1.nome', 'Neto')
            ->where('profissionais.0.acesso', null)
            ->where('profissionais.1.acesso', 'luan@example.com'));
});

it('não mostra pedidos a quem não é dono', function () {
    User::factory()->create();

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->get(route('profissionais.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('acesso', null)->where('pedidosDeAcesso', 0));
});

it('libera o acesso pela equipe e o painel abre para a pessoa', function () {
    $conta = User::factory()->create();
    $neto = Profissional::factory()->create(['nome' => 'Neto', 'papel' => Papel::Barbeiro]);

    $this->actingAs(usuarioDaEquipe())
        ->post(route('acesso.liberar', $conta), ['profissional_id' => $neto->id])
        ->assertRedirect(route('profissionais.index'))
        ->assertInertiaFlash('toast.message', 'Acesso liberado para Neto.');

    expect($neto->refresh()->user_id)->toBe($conta->id);
    $this->actingAs($conta->refresh())->get(route('dashboard'))->assertOk();
});

it('valida o profissional escolhido', function (callable $escolha, string $mensagem) {
    $conta = User::factory()->create();

    $this->actingAs(usuarioDaEquipe())
        ->from(route('profissionais.index'))
        ->post(route('acesso.liberar', $conta), ['profissional_id' => $escolha()])
        ->assertSessionHasErrors(['profissional_id' => $mensagem]);

    expect(Profissional::query()->where('user_id', $conta->id)->exists())->toBeFalse();
})->with([
    'nenhum' => [fn () => '', 'Escolha quem é essa pessoa na equipe.'],
    'inexistente' => [fn () => '00000000-0000-0000-0000-000000000000', 'Escolha um profissional da lista.'],
    'já tem conta' => [fn () => Profissional::factory()->for(User::factory())->create()->id, 'Escolha um profissional da lista.'],
    'desativado' => [fn () => Profissional::factory()->create(['ativo' => false])->id, 'Escolha um profissional da lista.'],
]);

it('recusa o pedido apagando a conta pendente', function () {
    $conta = User::factory()->create(['name' => 'Desconhecido']);

    $this->actingAs(usuarioDaEquipe())
        ->delete(route('acesso.recusar', $conta))
        ->assertRedirect(route('profissionais.index'))
        ->assertInertiaFlash('toast.message', 'Pedido de Desconhecido recusado.');

    expect(User::query()->find($conta->id))->toBeNull();
});

it('volta à Equipe com o motivo quando a conta recusada já tem movimentos', function () {
    $conta = User::factory()->create();
    Caixa::factory()->create(['aberto_por' => $conta->id]);

    $this->actingAs(usuarioDaEquipe())
        ->from(route('profissionais.index'))
        ->delete(route('acesso.recusar', $conta))
        ->assertRedirect(route('profissionais.index'))
        ->assertSessionHasErrors(['acesso' => 'Essa conta já registrou movimentos no sistema e não pode ser apagada.']);
});

it('só o dono libera ou recusa, e só conta pendente', function () {
    $conta = User::factory()->create();
    $neto = Profissional::factory()->create();
    $atendente = usuarioDaEquipe(Papel::Atendente);

    $this->actingAs($atendente)->post(route('acesso.liberar', $conta), ['profissional_id' => $neto->id])->assertForbidden();
    $this->actingAs($atendente)->delete(route('acesso.recusar', $conta))->assertForbidden();
    $this->actingAs(usuarioDaEquipe())->delete(route('acesso.recusar', $atendente))->assertForbidden();

    expect($neto->refresh()->user_id)->toBeNull()
        ->and(User::query()->find($conta->id))->not->toBeNull();
});
