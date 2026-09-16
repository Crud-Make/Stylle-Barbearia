<?php

declare(strict_types=1);

use App\Enums\CategoriaServico;
use App\Enums\Papel;
use App\Models\Profissional;
use App\Models\Servico;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * @return array<string, mixed>
 */
function servicoValido(array $sobrescrever = []): array
{
    return [
        'nome' => 'Luzes platinadas',
        'categoria' => 'extra',
        'preco' => '140.00',
        'duracao_min' => '120',
        'ativo' => '1',
        ...$sobrescrever,
    ];
}

it('lists the services to any active team member, without management for non-owners', function (Papel $papel) {
    Servico::factory()->create(['nome' => 'Barba', 'preco' => '30.00']);

    $this->actingAs(usuarioDaEquipe($papel))
        ->get(route('servicos.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('cadastros/servicos/index')
            ->where('podeGerenciar', false)
            ->has('servicos', 1)
            ->where('servicos.0.nome', 'Barba')
            ->where('servicos.0.preco', '30.00')
            ->where('servicos.0.duracao_min', 30));
})->with([Papel::Atendente, Papel::Barbeiro]);

it('lets the owner manage services', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))
        ->get(route('servicos.index'))
        ->assertInertia(fn (Assert $page) => $page->where('podeGerenciar', true));
});

it('forbids the registries to users outside the active team', function (Closure $usuario) {
    $this->actingAs($usuario())
        ->get(route('servicos.index'))
        ->assertForbidden();
})->with([
    'no professional linked' => [fn (): User => User::factory()->create()],
    'deactivated professional' => [function (): User {
        $user = User::factory()->create();
        Profissional::factory()->for($user)->inativo()->create();

        return $user;
    }],
]);

it('sends guests to the login page', function () {
    $this->get(route('servicos.index'))->assertRedirect(route('login'));
});

it('creates a service as the owner', function () {
    $dono = usuarioDaEquipe();

    $this->actingAs($dono)
        ->get(route('servicos.create'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('cadastros/servicos/form')
            ->where('servico', null));

    $this->actingAs($dono)
        ->post(route('servicos.store'), servicoValido())
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('servicos.index'));

    expect(Servico::query()->sole())
        ->nome->toBe('Luzes platinadas')
        ->categoria->toBe(CategoriaServico::Extra)
        ->preco->toBe('140.00')
        ->duracao_min->toBe(120)
        ->ativo->toBeTrue();
});

it('opens the edit page and updates a service, deactivating it when the checkbox is unchecked', function () {
    $servico = Servico::factory()->create();
    $dono = usuarioDaEquipe();

    $this->actingAs($dono)
        ->get(route('servicos.edit', $servico))
        ->assertInertia(fn (Assert $page) => $page
            ->component('cadastros/servicos/form')
            ->where('servico.id', $servico->id));

    $dados = servicoValido(['nome' => $servico->nome, 'preco' => '25.5']);
    unset($dados['ativo']);

    $this->actingAs($dono)
        ->put(route('servicos.update', $servico), $dados)
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('servicos.index'));

    expect($servico->refresh())->preco->toBe('25.50')->ativo->toBeFalse();
});

it('forbids non-owners from creating or changing services', function (Papel $papel) {
    $servico = Servico::factory()->create();
    $user = usuarioDaEquipe($papel);

    $this->actingAs($user)->get(route('servicos.create'))->assertForbidden();
    $this->actingAs($user)->get(route('servicos.edit', $servico))->assertForbidden();
    $this->actingAs($user)->post(route('servicos.store'), servicoValido())->assertForbidden();
    $this->actingAs($user)->put(route('servicos.update', $servico), servicoValido())->assertForbidden();

    expect(Servico::query()->count())->toBe(1);
})->with([Papel::Atendente, Papel::Barbeiro]);

// As mensagens são o contrato espelhado pelo schema Zod do front
// (frontend/src/schemas/cadastros/servico.ts): mudou aqui, muda lá.
it('rejects invalid services with the messages mirrored by the front-end schema', function (array $entrada, array $erros) {
    $this->actingAs(usuarioDaEquipe())
        ->from(route('servicos.create'))
        ->post(route('servicos.store'), servicoValido($entrada))
        ->assertSessionHasErrors($erros)
        ->assertRedirect(route('servicos.create'));
})->with([
    'blank fields' => [
        ['nome' => '', 'categoria' => '', 'preco' => '', 'duracao_min' => ''],
        [
            'nome' => 'O campo nome é obrigatório.',
            'categoria' => 'O campo categoria é obrigatório.',
            'preco' => 'O campo preço é obrigatório.',
            'duracao_min' => 'O campo duração é obrigatório.',
        ],
    ],
    'out of range' => [
        ['nome' => str_repeat('a', 256), 'categoria' => 'kids', 'preco' => '-1', 'duracao_min' => '0'],
        [
            'nome' => 'O campo nome não pode ter mais de 255 caracteres.',
            'categoria' => 'O valor selecionado para categoria é inválido.',
            'preco' => 'O campo preço deve ser pelo menos 0.',
            'duracao_min' => 'O campo duração deve ser pelo menos 1.',
        ],
    ],
    'wrong number formats' => [
        ['preco' => '30.555', 'duracao_min' => '30.5'],
        [
            'preco' => 'O campo preço deve ter no máximo 2 casas decimais.',
            'duracao_min' => 'O campo duração deve ser um número inteiro.',
        ],
    ],
]);

it('rejects a service name already in the catalog, but keeps the own name on update', function () {
    $servico = Servico::factory()->create(['nome' => 'Cabelo']);
    $dono = usuarioDaEquipe();

    $this->actingAs($dono)
        ->post(route('servicos.store'), servicoValido(['nome' => 'Cabelo']))
        ->assertSessionHasErrors(['nome' => 'Este nome já está em uso.']);

    $this->actingAs($dono)
        ->put(route('servicos.update', $servico), servicoValido(['nome' => 'Cabelo']))
        ->assertSessionHasNoErrors();
});
