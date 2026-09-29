<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Enums\Periodo;
use App\Models\Profissional;
use App\Models\RegraComissao;
use App\Models\RegraComissaoFaixa;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * @return array<string, mixed>
 */
function profissionalValido(array $sobrescrever = []): array
{
    return [
        'nome' => 'Eduardo',
        'papel' => 'barbeiro',
        'nivel' => '3',
        'faz_atendimento' => '1',
        'ativo' => '1',
        'recebe_comissao' => '1',
        'periodo' => 'mensal',
        'faixas' => [
            ['a_partir_de' => '0', 'percentual' => '50'],
            ['a_partir_de' => '30', 'percentual' => '60'],
        ],
        ...$sobrescrever,
    ];
}

it('lists the team with each commission rule, tiers in ascending order', function () {
    $eduardo = Profissional::factory()->create(['nome' => 'Eduardo']);
    RegraComissao::factory()->create(['profissional_id' => $eduardo->id, 'periodo' => Periodo::Semanal]);
    RegraComissaoFaixa::factory()->create(['profissional_id' => $eduardo->id, 'a_partir_de' => 30, 'percentual' => '60.00']);
    RegraComissaoFaixa::factory()->create(['profissional_id' => $eduardo->id, 'a_partir_de' => 0, 'percentual' => '50.00']);
    $barbeiro = usuarioDaEquipe(Papel::Barbeiro);
    $barbeiro->profissional?->update(['nome' => 'Zeca']);

    $this->actingAs($barbeiro)
        ->get(route('profissionais.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('cadastros/profissionais/index')
            ->where('podeGerenciar', false)
            ->has('profissionais', 2)
            ->where('profissionais.0.nome', 'Eduardo')
            ->where('profissionais.0.faz_atendimento', true)
            ->where('profissionais.0.comissao.periodo', 'semanal')
            ->where('profissionais.0.comissao.faixas', [
                ['a_partir_de' => 0, 'percentual' => '50.00'],
                ['a_partir_de' => 30, 'percentual' => '60.00'],
            ])
            ->where('profissionais.1.comissao', null));
});

it('creates a barber with a tiered commission as the owner', function () {
    $dono = usuarioDaEquipe();

    $this->actingAs($dono)
        ->get(route('profissionais.create'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('cadastros/profissionais/form')
            ->where('profissional', null));

    $this->actingAs($dono)
        ->post(route('profissionais.store'), profissionalValido())
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profissionais.index'));

    $eduardo = Profissional::query()->where('nome', 'Eduardo')->sole();

    expect($eduardo)
        ->papel->toBe(Papel::Barbeiro)
        ->nivel->toBe(3)
        ->faz_atendimento->toBeTrue()
        ->and($eduardo->regraComissao?->periodo)->toBe(Periodo::Mensal)
        ->and($eduardo->regraComissao?->faixas()->orderBy('a_partir_de')->pluck('percentual')->all())->toBe(['50.00', '60.00']);
});

it('ignores period and tiers when the professional does not receive commission', function () {
    $profissional = Profissional::factory()->create();
    RegraComissao::factory()->create(['profissional_id' => $profissional->id]);
    $dono = usuarioDaEquipe();

    $this->actingAs($dono)
        ->get(route('profissionais.edit', $profissional))
        ->assertInertia(fn (Assert $page) => $page
            ->component('cadastros/profissionais/form')
            ->where('profissional.comissao.periodo', 'semanal'));

    $this->actingAs($dono)
        ->put(route('profissionais.update', $profissional), [
            'nome' => 'Ariele',
            'papel' => 'atendente',
            'nivel' => '',
            'periodo' => 'anual',
            'faixas' => [['a_partir_de' => '5', 'percentual' => '200']],
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profissionais.index'));

    expect($profissional->refresh())
        ->nome->toBe('Ariele')
        ->papel->toBe(Papel::Atendente)
        ->nivel->toBeNull()
        ->faz_atendimento->toBeFalse()
        ->ativo->toBeFalse()
        ->and(RegraComissao::query()->count())->toBe(0);
});

it('forbids non-owners from creating or changing the team', function (Papel $papel) {
    $profissional = Profissional::factory()->create();
    $user = usuarioDaEquipe($papel);

    $this->actingAs($user)->get(route('profissionais.create'))->assertForbidden();
    $this->actingAs($user)->get(route('profissionais.edit', $profissional))->assertForbidden();
    $this->actingAs($user)->post(route('profissionais.store'), profissionalValido())->assertForbidden();
    $this->actingAs($user)->put(route('profissionais.update', $profissional), profissionalValido())->assertForbidden();

    expect(Profissional::query()->count())->toBe(2);
})->with([Papel::Atendente, Papel::Barbeiro]);

it('forbids the team list to users outside the team', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('profissionais.index'))
        ->assertForbidden();
});

// As mensagens são o contrato espelhado pelo schema Zod do front
// (frontend/src/schemas/cadastros/profissional.ts): mudou aqui, muda lá.
it('rejects invalid professionals with the messages mirrored by the front-end schema', function (array $entrada, array $erros) {
    $this->actingAs(usuarioDaEquipe())
        ->from(route('profissionais.create'))
        ->post(route('profissionais.store'), profissionalValido($entrada))
        ->assertSessionHasErrors($erros)
        ->assertRedirect(route('profissionais.create'));
})->with([
    'blank fields' => [
        ['nome' => '', 'papel' => '', 'periodo' => '', 'faixas' => []],
        [
            'nome' => 'O campo nome é obrigatório.',
            'papel' => 'O campo papel é obrigatório.',
            'periodo' => 'O campo período é obrigatório.',
            'faixas' => 'O campo faixas é obrigatório.',
        ],
    ],
    'invalid choices' => [
        ['papel' => 'gerente', 'nivel' => '4', 'periodo' => 'anual'],
        [
            'papel' => 'O valor selecionado para papel é inválido.',
            'nivel' => 'O campo nível não pode ser maior que 3.',
            'periodo' => 'O valor selecionado para período é inválido.',
        ],
    ],
    'invalid tier values' => [
        ['faixas' => [['a_partir_de' => '', 'percentual' => '100.5']]],
        [
            'faixas.0.a_partir_de' => 'O campo a partir de é obrigatório.',
            'faixas.0.percentual' => 'O campo percentual não pode ser maior que 100.',
        ],
    ],
    'first tier above zero' => [
        ['faixas' => [['a_partir_de' => '10', 'percentual' => '40']]],
        ['faixas' => 'A primeira faixa deve começar em 0 atendimentos.'],
    ],
    'salary not in reais' => [
        ['salario_fixo' => 'seiscentos'],
        ['salario_fixo' => 'Informe o salário em reais, como 600,00.'],
    ],
    'zero salary' => [
        ['salario_fixo' => '0'],
        ['salario_fixo' => 'O salário deve ser maior que zero. Sem salário fixo, deixe em branco.'],
    ],
    'tiers out of order' => [
        ['faixas' => [['a_partir_de' => '0', 'percentual' => '50'], ['a_partir_de' => '30', 'percentual' => '60'], ['a_partir_de' => '30', 'percentual' => '70']]],
        ['faixas' => 'Cada faixa deve começar em mais atendimentos que a anterior.'],
    ],
]);

it('guarda o salário fixo por mês da atendente, digitado em reais', function () {
    $this->actingAs(usuarioDaEquipe())
        ->post(route('profissionais.store'), [
            'nome' => 'Ariele', 'papel' => 'atendente', 'ativo' => '1', 'salario_fixo' => '600,00',
        ])
        ->assertSessionHasNoErrors();

    $ariele = Profissional::query()->where('nome', 'Ariele')->sole();

    expect($ariele->salario_fixo)->toBe('600.00')->and($ariele->regraComissao)->toBeNull();

    $this->actingAs(usuarioDaEquipe())
        ->put(route('profissionais.update', $ariele), ['nome' => 'Ariele', 'papel' => 'atendente', 'ativo' => '1', 'salario_fixo' => ''])
        ->assertSessionHasNoErrors();

    expect($ariele->refresh()->salario_fixo)->toBeNull();
});

it('mostra o salário fixo na Equipe só para o dono', function () {
    Profissional::factory()->atendente()->comSalario('600.00')->create(['nome' => 'Ariele']);
    $salarioNaLista = fn (Assert $page) => $page->where(
        'profissionais',
        fn ($lista) => collect($lista)->firstWhere('nome', 'Ariele')['salario_fixo'] === '600.00',
    );

    $this->actingAs(usuarioDaEquipe(Papel::Dono))->get(route('profissionais.index'))->assertInertia($salarioNaLista);

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->get(route('profissionais.index'))
        ->assertInertia(fn (Assert $page) => $page->where(
            'profissionais',
            fn ($lista) => collect($lista)->firstWhere('nome', 'Ariele')['salario_fixo'] === null,
        ));
});
