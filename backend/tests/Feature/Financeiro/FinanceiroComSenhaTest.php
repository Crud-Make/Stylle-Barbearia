<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Controllers\Financeiro\SenhaDoFinanceiroController;
use App\Http\Middleware\EsquecerSenhaDoFinanceiro;
use App\Http\Middleware\SenhaDoFinanceiro;
use App\Http\Requests\Financeiro\EntrarNoFinanceiroRequest;
use App\Http\Requests\Financeiro\TrocarSenhaDoFinanceiroRequest;
use App\Models\Configuracao;
use App\Rules\SenhaDoFinanceiroCorreta;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

covers(
    SenhaDoFinanceiro::class,
    EsquecerSenhaDoFinanceiro::class,
    SenhaDoFinanceiroController::class,
    EntrarNoFinanceiroRequest::class,
    TrocarSenhaDoFinanceiroRequest::class,
    SenhaDoFinanceiroCorreta::class,
);

function criarSenhaDoFinanceiro(string $senha = '1234'): void
{
    Configuracao::query()->create([
        'chave' => Configuracao::SENHA_DO_FINANCEIRO,
        'valor' => ['hash' => Hash::make($senha)],
    ]);
}

it('pede a senha ao entrar no Financeiro e abre depois da senha certa', function () {
    criarSenhaDoFinanceiro();
    $dono = usuarioDaEquipe(Papel::Dono);

    $this->actingAs($dono)->get(route('financeiro.index'))->assertRedirect(route('financeiro.senha'));
    $this->actingAs($dono)->post(route('financeiro.senha.entrar'), ['senha' => '1234'])
        ->assertRedirect(route('financeiro.index'));
    $this->actingAs($dono)->get(route('financeiro.index'))->assertOk();
});

it('a senha do login não abre o Financeiro', function () {
    criarSenhaDoFinanceiro();
    $dono = usuarioDaEquipe(Papel::Dono);

    $this->actingAs($dono)->post(route('financeiro.senha.entrar'), ['senha' => 'password'])
        ->assertSessionHasErrors(['senha' => 'Senha do Financeiro errada.']);
    $this->actingAs($dono)->get(route('financeiro.index'))->assertRedirect(route('financeiro.senha'));
});

it('mostra a tela da senha dizendo se ela já foi criada', function () {
    $dono = usuarioDaEquipe(Papel::Dono);

    $this->actingAs($dono)->get(route('financeiro.senha'))->assertOk()
        ->assertInertia(fn (Assert $pagina) => $pagina->component('financeiro/senha')->where('financeiroTemSenha', false));

    criarSenhaDoFinanceiro();

    $this->actingAs($dono)->get(route('financeiro.senha'))
        ->assertInertia(fn (Assert $pagina) => $pagina->where('financeiroTemSenha', true));
});

it('sem senha criada, a primeira entrada cria a senha e já abre o Financeiro', function () {
    $dono = usuarioDaEquipe(Papel::Dono);

    $this->actingAs($dono)->post(route('financeiro.senha.entrar'), ['senha' => '4321', 'senha_confirmation' => '4321'])
        ->assertRedirect(route('financeiro.index'));

    $this->actingAs($dono)->get(route('financeiro.index'))->assertOk();
    expect(Hash::check('4321', Configuracao::senhaDoFinanceiro() ?? ''))->toBeTrue();
});

it('criar a senha pede a mesma senha duas vezes e pelo menos 4 caracteres', function () {
    $dono = usuarioDaEquipe(Papel::Dono);

    $this->actingAs($dono)->post(route('financeiro.senha.entrar'), ['senha' => '4321', 'senha_confirmation' => '1111'])
        ->assertSessionHasErrors(['senha' => 'As duas senhas não são iguais.']);
    $this->actingAs($dono)->post(route('financeiro.senha.entrar'), ['senha' => '12', 'senha_confirmation' => '12'])
        ->assertSessionHasErrors(['senha' => 'A senha precisa de pelo menos 4 caracteres.']);

    expect(Configuracao::senhaDoFinanceiro())->toBeNull();
});

it('não pede de novo enquanto a pessoa está no Financeiro trocando de mês', function () {
    criarSenhaDoFinanceiro();
    $dono = usuarioDaEquipe(Papel::Dono);
    $this->actingAs($dono)->post(route('financeiro.senha.entrar'), ['senha' => '1234']);

    $this->travel(20)->minutes();

    $this->actingAs($dono)->get(route('financeiro.index', ['mes' => '2026-08']))->assertOk();
});

it('pede de novo quando volta ao Financeiro depois de ir para outra tela', function () {
    criarSenhaDoFinanceiro();
    $dono = usuarioDaEquipe(Papel::Dono);
    $this->actingAs($dono)->post(route('financeiro.senha.entrar'), ['senha' => '1234']);

    $this->actingAs($dono)->get(route('caixa.index'))->assertOk();

    $this->actingAs($dono)->get(route('financeiro.index'))->assertRedirect(route('financeiro.senha'));
});

it('o prefetch do menu não conta como sair do Financeiro', function () {
    criarSenhaDoFinanceiro();
    $dono = usuarioDaEquipe(Papel::Dono);
    $this->actingAs($dono)->post(route('financeiro.senha.entrar'), ['senha' => '1234']);

    $this->actingAs($dono)->withHeader('Purpose', 'prefetch')->get(route('caixa.index'));

    $this->actingAs($dono)->get(route('financeiro.index'))->assertOk();
});

it('fechar o mês sem a senha volta para o Financeiro depois da senha', function () {
    criarSenhaDoFinanceiro();
    $dono = usuarioDaEquipe(Papel::Dono);

    $this->actingAs($dono)->post(route('financeiro.fechar'), ['mes' => '2026-08'])
        ->assertRedirect(route('financeiro.senha'));
    $this->actingAs($dono)->post(route('financeiro.senha.entrar'), ['senha' => '1234'])
        ->assertRedirect(route('financeiro.index'));
});

it('troca a senha de dentro do Financeiro', function () {
    criarSenhaDoFinanceiro();
    $dono = usuarioDaEquipe(Papel::Dono);
    $this->actingAs($dono)->post(route('financeiro.senha.entrar'), ['senha' => '1234']);

    $this->actingAs($dono)->put(route('financeiro.senha.trocar'), ['senha' => '9999', 'senha_confirmation' => '9999'])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect(Hash::check('9999', Configuracao::senhaDoFinanceiro() ?? ''))->toBeTrue();
});

it('trocar a senha exige estar dentro do Financeiro', function () {
    criarSenhaDoFinanceiro();

    $this->actingAs(usuarioDaEquipe(Papel::Dono))
        ->put(route('financeiro.senha.trocar'), ['senha' => '9999', 'senha_confirmation' => '9999'])
        ->assertRedirect(route('financeiro.senha'));

    expect(Hash::check('1234', Configuracao::senhaDoFinanceiro() ?? ''))->toBeTrue();
});

it('quem não é dono não entra nem cria a senha', function () {
    $barbeiro = usuarioDaEquipe(Papel::Barbeiro);

    $this->actingAs($barbeiro)->get(route('financeiro.senha'))->assertForbidden();
    $this->actingAs($barbeiro)->post(route('financeiro.senha.entrar'), ['senha' => '4321', 'senha_confirmation' => '4321'])
        ->assertForbidden();

    expect(Configuracao::senhaDoFinanceiro())->toBeNull();
});

it('limita as tentativas de senha', function () {
    criarSenhaDoFinanceiro();
    $dono = usuarioDaEquipe(Papel::Dono);

    foreach (range(1, 6) as $tentativa) {
        $this->actingAs($dono)->postJson(route('financeiro.senha.entrar'), ['senha' => 'errada'])->assertStatus(422);
    }

    $this->actingAs($dono)->postJson(route('financeiro.senha.entrar'), ['senha' => '1234'])->assertTooManyRequests();
});
