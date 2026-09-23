<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Enums\StatusAgendamento;
use App\Http\Controllers\Agenda\ClienteDaAgendaController;
use App\Http\Controllers\Agenda\ClienteDoHorarioController;
use App\Http\Requests\Agenda\CorrigirClienteRequest;
use App\Http\Requests\Agenda\TrocarClienteRequest;
use App\Models\Agendamento;
use App\Models\Cliente;
use App\Policies\ClientePolicy;
use App\Queries\Agenda\ClientesParaMarcarQuery;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

covers(
    ClienteDoHorarioController::class,
    ClienteDaAgendaController::class,
    TrocarClienteRequest::class,
    CorrigirClienteRequest::class,
    ClientePolicy::class,
);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 08:00:00', 'America/Sao_Paulo'));
    $this->horario = Agendamento::factory()->create([
        'inicio' => CarbonImmutable::parse('2026-09-16 10:00', 'America/Sao_Paulo')->utc(),
        'fim' => CarbonImmutable::parse('2026-09-16 11:00', 'America/Sao_Paulo')->utc(),
    ]);
});

it('troca o cliente do horário por um cadastrado e mostra na grade', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    $pedro = Cliente::factory()->create(['nome' => 'Pedro']);

    $this->actingAs($atendente)->put(route('agenda.trocar-cliente', $this->horario), ['cliente_id' => $pedro->id])
        ->assertRedirect(route('agenda.index', ['data' => '2026-09-16']))
        ->assertInertiaFlash('toast.message', 'Cliente do horário trocado.');

    $this->actingAs($atendente)->get(route('agenda.index', ['data' => '2026-09-16']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('agenda.horarios.0.clienteId', $pedro->id)
            ->where('agenda.horarios.0.cliente', 'Pedro'));
});

it('troca o cliente do horário por um novo, cadastrado junto', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->put(route('agenda.trocar-cliente', $this->horario), [
        'cliente_novo' => ['nome' => ' Rafa  Mendes ', 'aniversario' => '18/09/1995', 'telefone' => '(61) 99812-3344'],
    ])->assertSessionHasNoErrors();

    $rafa = Cliente::query()->where('nome', 'Rafa Mendes')->sole();
    expect($rafa)->telefone->toBe('+5561998123344')->ano_nascimento->toBe(1995)
        ->and($this->horario->refresh()->cliente_id)->toBe($rafa->id);
});

it('valida a troca, barra barbeiro e horário que já não está marcado', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);

    $this->actingAs($atendente)->put(route('agenda.trocar-cliente', $this->horario), [])
        ->assertSessionHasErrors(['cliente_id' => 'Escolha o cliente.']);
    $this->actingAs($atendente)->put(route('agenda.trocar-cliente', $this->horario), ['cliente_novo' => ['nome' => 'Rafa', 'aniversario' => '31/04']])
        ->assertSessionHasErrors(['cliente_novo.aniversario' => 'Informe o aniversário como 22/09 ou 22/09/1995.']);
    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->put(route('agenda.trocar-cliente', $this->horario), ['cliente_id' => Cliente::factory()->create()->id])
        ->assertForbidden();

    $this->horario->update(['status' => StatusAgendamento::Atendido]);
    $this->actingAs($atendente)->put(route('agenda.trocar-cliente', $this->horario), ['cliente_id' => Cliente::factory()->create()->id])
        ->assertForbidden();
});

it('corrige nome, aniversário e WhatsApp pela agenda sem mexer na observação', function () {
    $cliente = Cliente::factory()->create(['nome' => 'Joao', 'observacao' => 'Alergia a pomada', 'telefone' => null]);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->from(route('agenda.index'))
        ->put(route('agenda.corrigir-cliente', $cliente), ['nome' => ' João  Silva ', 'aniversario' => '22/09/1990', 'telefone' => '61 99812 3344', 'cidade' => 'Sobradinho'])
        ->assertRedirect(route('agenda.index'))
        ->assertInertiaFlash('toast.message', 'Cliente atualizado.');

    expect($cliente->refresh())
        ->nome->toBe('João Silva')
        ->aniversario->toBe('09-22')
        ->ano_nascimento->toBe(1990)
        ->telefone->toBe('+5561998123344')
        ->cidade->toBe('Sobradinho')
        ->observacao->toBe('Alergia a pomada');

    $naBusca = collect(app(ClientesParaMarcarQuery::class)->handle())->firstWhere('id', $cliente->id);
    expect($naBusca)->aniversario->toBe('22/09/1990')->cidade->toBe('Sobradinho');
});

it('valida a correção e deixa só quem marca corrigir pela agenda', function () {
    Cliente::factory()->create(['telefone' => '+5561998123344']);
    $cliente = Cliente::factory()->create();

    $this->actingAs(usuarioDaEquipe(Papel::Dono))->put(route('agenda.corrigir-cliente', $cliente), ['nome' => '', 'aniversario' => '30/02', 'telefone' => '(61) 99812-3344'])
        ->assertSessionHasErrors([
            'nome',
            'aniversario' => 'Informe o aniversário como 22/09 ou 22/09/1995.',
            'telefone' => 'Este telefone já é de outro cliente.',
        ]);
    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->put(route('agenda.corrigir-cliente', $cliente), ['nome' => 'Outro'])
        ->assertForbidden();
});
