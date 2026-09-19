<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Models\Atendimento;
use App\Models\Cliente;
use App\Models\User;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

it('lists clients alphabetically and searches by name or phone digits', function () {
    Cliente::factory()->create(['nome' => 'Rikelme', 'telefone' => '+5561999998888']);
    Cliente::factory()->create(['nome' => 'Daniel', 'telefone' => null]);
    Cliente::factory()->create(['nome' => 'daniela', 'telefone' => '+5561988887777']);
    $atendente = usuarioDaEquipe(Papel::Atendente);

    $this->actingAs($atendente)
        ->get(route('clientes.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('cadastros/clientes/index')
            ->where('podeGerenciar', false)
            ->where('clientes.data.0.nome', 'Daniel')
            ->has('clientes.data', 3));

    $this->actingAs($atendente)
        ->get(route('clientes.index', ['busca' => 'DANI']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('busca', 'DANI')
            ->has('clientes.data', 2));

    $this->actingAs($atendente)
        ->get(route('clientes.index', ['busca' => '(61) 99999']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('clientes.data', 1)
            ->where('clientes.data.0.nome', 'Rikelme'));
});

it('shows how many visits each client had and how long since the last one', function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 12:00', 'America/Sao_Paulo'));
    $sumido = Cliente::factory()->create(['nome' => 'Bruno']);
    Atendimento::factory()->for($sumido)->create(['data' => '2026-07-01']);
    Atendimento::factory()->for($sumido)->create(['data' => '2026-08-02']);
    Cliente::factory()->create(['nome' => 'Caio']);

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))
        ->get(route('clientes.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('clientes.data.0.atendimentos', 2)
            ->where('clientes.data.0.ultimaVisita', '2026-08-02')
            ->where('clientes.data.0.diasSemVisita', 45)
            ->where('clientes.data.1.atendimentos', 0)
            ->where('clientes.data.1.ultimaVisita', null)
            ->where('clientes.data.1.diasSemVisita', null));
});

it('counts a visit made today as zero days away, even late at night in São Paulo', function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 23:30', 'America/Sao_Paulo'));
    $cliente = Cliente::factory()->create();
    Atendimento::factory()->for($cliente)->create(['data' => '2026-09-16']);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))
        ->get(route('clientes.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('clientes.data.0.ultimaVisita', '2026-09-16')
            ->where('clientes.data.0.diasSemVisita', 0));
});

it('lets the owner manage clients', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))
        ->get(route('clientes.index'))
        ->assertInertia(fn (Assert $page) => $page->where('podeGerenciar', true));
});

it('treats like wildcards in the search as plain text', function () {
    Cliente::factory()->create(['nome' => 'Ana']);

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))
        ->get(route('clientes.index', ['busca' => '%']))
        ->assertInertia(fn (Assert $page) => $page->has('clientes.data', 0));
});

it('creates a client normalizing the phone to E.164', function () {
    $dono = usuarioDaEquipe();

    $this->actingAs($dono)
        ->get(route('clientes.create'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('cadastros/clientes/form')
            ->where('cliente', null));

    $this->actingAs($dono)
        ->post(route('clientes.store'), ['nome' => ' Rikelme ', 'telefone' => '(61) 99999-8888', 'aniversario' => '22/09', 'cidade' => '  Planaltina   de Goiás ', 'observacao' => ''])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('clientes.index'));

    expect(Cliente::query()->sole())
        ->nome->toBe('Rikelme')
        ->telefone->toBe('+5561999998888')
        ->cidade->toBe('Planaltina de Goiás')
        ->observacao->toBeNull();
});

it('rejects a phone already used by another client, even typed differently, but keeps the own phone on update', function () {
    $cliente = Cliente::factory()->create(['telefone' => '+5561999998888']);
    $dono = usuarioDaEquipe();

    $this->actingAs($dono)
        ->post(route('clientes.store'), ['nome' => 'Outro', 'telefone' => '61 99999 8888'])
        ->assertSessionHasErrors(['telefone' => 'Este telefone já é de outro cliente.']);

    $this->actingAs($dono)
        ->get(route('clientes.edit', $cliente))
        ->assertInertia(fn (Assert $page) => $page
            ->component('cadastros/clientes/form')
            ->where('cliente.telefone', '+5561999998888'));

    $this->actingAs($dono)
        ->put(route('clientes.update', $cliente), ['nome' => 'Rikelme', 'telefone' => '+5561999998888', 'observacao' => 'kids'])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('clientes.index'));

    expect($cliente->refresh())->nome->toBe('Rikelme')->observacao->toBe('kids');
});

it('forbids non-owners from creating or changing clients', function (Papel $papel) {
    $cliente = Cliente::factory()->create();
    $user = usuarioDaEquipe($papel);

    $this->actingAs($user)->get(route('clientes.create'))->assertForbidden();
    $this->actingAs($user)->get(route('clientes.edit', $cliente))->assertForbidden();
    $this->actingAs($user)->post(route('clientes.store'), ['nome' => 'Novo'])->assertForbidden();
    $this->actingAs($user)->put(route('clientes.update', $cliente), ['nome' => 'Novo'])->assertForbidden();

    expect(Cliente::query()->count())->toBe(1);
})->with([Papel::Atendente, Papel::Barbeiro]);

it('forbids the client list to users outside the team', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('clientes.index'))
        ->assertForbidden();
});

// As mensagens são o contrato espelhado pelo schema Zod do front
// (frontend/src/schemas/cadastros/cliente.ts): mudou aqui, muda lá.
it('rejects invalid clients with the messages mirrored by the front-end schema', function (array $entrada, array $erros) {
    $this->actingAs(usuarioDaEquipe())
        ->from(route('clientes.create'))
        ->post(route('clientes.store'), $entrada)
        ->assertSessionHasErrors($erros)
        ->assertRedirect(route('clientes.create'));
})->with([
    'blank name and birthday' => [
        ['nome' => '   ', 'aniversario' => ''],
        ['nome' => 'O campo nome é obrigatório.', 'aniversario' => 'Informe o aniversário do cliente.'],
    ],
    'too long' => [
        ['nome' => str_repeat('a', 256), 'observacao' => str_repeat('a', 1001)],
        [
            'nome' => 'O campo nome não pode ter mais de 255 caracteres.',
            'observacao' => 'O campo observação não pode ter mais de 1000 caracteres.',
        ],
    ],
]);

it('rejects a phone that cannot be recognized, on the server only', function () {
    $this->actingAs(usuarioDaEquipe())
        ->post(route('clientes.store'), ['nome' => 'Rikelme', 'telefone' => '9999-8888'])
        ->assertSessionHasErrors(['telefone' => 'Informe o telefone com DDD, como (61) 99999-8888.']);
});

it('requires the birthday to create a client but not to edit one that came without it', function () {
    $antigo = Cliente::factory()->create(['nome' => 'Da planilha', 'telefone' => null]);

    $this->actingAs(usuarioDaEquipe())
        ->put(route('clientes.update', $antigo), ['nome' => 'Da planilha', 'telefone' => '(61) 97777-6666'])
        ->assertSessionHasNoErrors();

    expect($antigo->refresh())->telefone->toBe('+5561977776666')->aniversario->toBeNull();
});

it('saves the birthday with or without the year and shows it back as typed', function () {
    $dono = usuarioDaEquipe();

    $this->actingAs($dono)
        ->post(route('clientes.store'), ['nome' => 'Rafa', 'aniversario' => '22/09/1995'])
        ->assertSessionHasNoErrors();
    $cliente = Cliente::query()->sole();

    expect($cliente)->aniversario->toBe('09-22')->ano_nascimento->toBe(1995);

    $this->actingAs($dono)
        ->put(route('clientes.update', $cliente), ['nome' => 'Rafa', 'aniversario' => '5/3'])
        ->assertSessionHasNoErrors();

    $this->actingAs($dono)
        ->get(route('clientes.edit', $cliente))
        ->assertInertia(fn (Assert $page) => $page->where('cliente.aniversario', '05/03'));
});

it('rejects a birthday that does not exist', function () {
    $this->actingAs(usuarioDaEquipe())
        ->post(route('clientes.store'), ['nome' => 'Rafa', 'aniversario' => '31/04'])
        ->assertSessionHasErrors(['aniversario' => 'Informe o aniversário como 22/09 ou 22/09/1995.']);
});
