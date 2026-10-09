<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Enums\StatusAgendamento;
use App\Http\Controllers\Agenda\AgendaController;
use App\Http\Controllers\Agenda\RemarcacaoController;
use App\Http\Requests\Agenda\AlterarSituacaoRequest;
use App\Http\Requests\Agenda\MarcarHorarioRequest;
use App\Http\Requests\Agenda\RemarcarHorarioRequest;
use App\Http\Requests\Agenda\VerAgendaRequest;
use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\HorarioTrabalho;
use App\Models\Profissional;
use App\Models\Servico;
use App\Models\User;
use App\Policies\AgendamentoPolicy;
use App\Queries\Agenda\AgendaDoDiaQuery;
use App\Queries\Agenda\ClientesParaMarcarQuery;
use App\Queries\Agenda\SemanaDaAgendaQuery;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

covers(
    AgendaDoDiaQuery::class,
    ClientesParaMarcarQuery::class,
    SemanaDaAgendaQuery::class,
    AgendaController::class,
    RemarcacaoController::class,
    VerAgendaRequest::class,
    MarcarHorarioRequest::class,
    RemarcarHorarioRequest::class,
    AlterarSituacaoRequest::class,
    AgendamentoPolicy::class,
);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 08:00:00', 'America/Sao_Paulo'));
    $this->barbeiro = Profissional::factory()->create(['nome' => 'Eduardo']);
    HorarioTrabalho::factory()->for($this->barbeiro)->create(['dia_semana' => 3]);
    $this->servico = Servico::factory()->create(['nome' => 'Cabelo', 'duracao_min' => 60, 'preco' => '30.00']);
});

it('marca um horário pela tela e mostra na agenda do dia', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    // A atendente não corta: sem isso o nome aleatório dela pode vir antes de Eduardo na grade.
    $atendente->profissional?->update(['faz_atendimento' => false]);
    $cliente = Cliente::factory()->create(['nome' => 'Rikelme']);

    $this->actingAs($atendente)->post(route('agenda.marcar'), [
        'chave_idempotencia' => (string) Str::uuid(),
        'profissional_id' => $this->barbeiro->id,
        'cliente_id' => $cliente->id,
        'data' => '2026-09-16',
        'hora' => '14:00',
        'servicos' => [$this->servico->id],
        'observacao' => 'kids',
    ])->assertRedirect(route('agenda.index', ['data' => '2026-09-16']));

    $this->actingAs($atendente)->get(route('agenda.index', ['data' => '2026-09-16']))
        ->assertInertia(fn (Assert $page) => $page
            ->component('agenda/index')
            ->where('podeMarcar', true)
            ->missing('clientes')
            ->where('agenda.barbeiros.0.nome', 'Eduardo')
            ->where('agenda.barbeiros.0.inicio', '09:00')
            ->missing('agenda.barbeiros.0.almocoInicio')
            ->has('agenda.horarios', 1)
            ->where('agenda.horarios.0.inicio', '14:00')
            ->where('agenda.horarios.0.fim', '15:00')
            ->where('agenda.horarios.0.cliente', 'Rikelme')
            ->where('agenda.horarios.0.servicos', 'Cabelo')
            ->where('agenda.horarios.0.origem', 'balcao')
            ->where('agenda.servicos.0.precoCentavos', 3000)
            ->reloadOnly('clientes', fn (Assert $recarga) => $recarga->where('clientes.0.nome', 'Rikelme')));
});

it('mostra só os horários do dia pedido, sem os cancelados, e sem jornada na folga', function () {
    $noDia = fn (string $data, string $hora) => ['inicio' => CarbonImmutable::parse("{$data} {$hora}", 'America/Sao_Paulo')->utc(), 'fim' => CarbonImmutable::parse("{$data} {$hora}", 'America/Sao_Paulo')->utc()->addMinutes(30)];
    Agendamento::factory()->for($this->barbeiro)->create($noDia('2026-09-16', '23:30'));
    Agendamento::factory()->for($this->barbeiro)->create($noDia('2026-09-17', '00:00'));
    Agendamento::factory()->for($this->barbeiro)->cancelado()->create($noDia('2026-09-16', '10:00'));

    $agenda = app(AgendaDoDiaQuery::class)->handle(CarbonImmutable::parse('2026-09-16', 'America/Sao_Paulo'));
    $domingo = app(AgendaDoDiaQuery::class)->handle(CarbonImmutable::parse('2026-09-20', 'America/Sao_Paulo'));

    expect(array_map(fn ($horario) => $horario->inicio, $agenda->horarios))->toBe(['23:30'])
        ->and($domingo->barbeiros[0]->inicio)->toBeNull();
});

it('conta os clientes de cada dia da semana, de segunda a domingo, e marca os dias em que alguém atende', function () {
    $noDia = fn (string $data, string $hora) => ['inicio' => CarbonImmutable::parse("{$data} {$hora}", 'America/Sao_Paulo')->utc(), 'fim' => CarbonImmutable::parse("{$data} {$hora}", 'America/Sao_Paulo')->utc()->addMinutes(30)];
    Agendamento::factory()->for($this->barbeiro)->create($noDia('2026-09-14', '00:00'));
    Agendamento::factory()->for($this->barbeiro)->create($noDia('2026-09-16', '23:30'));
    Agendamento::factory()->for($this->barbeiro)->atendido()->create($noDia('2026-09-16', '09:00'));
    Agendamento::factory()->for($this->barbeiro)->cancelado()->create($noDia('2026-09-16', '10:00'));
    Agendamento::factory()->for($this->barbeiro)->create(['status' => StatusAgendamento::Faltou] + $noDia('2026-09-17', '10:00'));
    Agendamento::factory()->for($this->barbeiro)->create($noDia('2026-09-13', '23:30'));
    Agendamento::factory()->for($this->barbeiro)->create($noDia('2026-09-21', '00:00'));
    $inativo = Profissional::factory()->create(['ativo' => false]);
    HorarioTrabalho::factory()->for($inativo)->create(['dia_semana' => 6]);

    $semana = app(SemanaDaAgendaQuery::class)->handle(CarbonImmutable::parse('2026-09-20', 'America/Sao_Paulo'));

    expect(array_map(fn ($dia) => [$dia->data, $dia->marcados, $dia->atende], $semana))->toBe([
        ['2026-09-14', 1, false],
        ['2026-09-15', 0, false],
        ['2026-09-16', 2, true],
        ['2026-09-17', 0, false],
        ['2026-09-18', 0, false],
        ['2026-09-19', 0, false],
        ['2026-09-20', 0, false],
    ]);

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->get(route('agenda.index', ['data' => '2026-09-16']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('semana', 7)
            ->where('semana.2', ['data' => '2026-09-16', 'marcados' => 2, 'atende' => true]));
});

it('devolve o erro da regra no campo hora e dá falta pela tela', function () {
    $dono = usuarioDaEquipe(Papel::Dono);

    $this->actingAs($dono)->from(route('agenda.index'))->post(route('agenda.marcar'), [
        'chave_idempotencia' => (string) Str::uuid(),
        'profissional_id' => $this->barbeiro->id,
        'data' => '2026-09-16',
        'hora' => '08:30',
        'servicos' => [$this->servico->id],
    ])->assertSessionHasErrors(['hora' => 'Fora do horário de trabalho (09:00 às 19:00).']);

    $horario = Agendamento::factory()->for($this->barbeiro)->create();
    $this->actingAs($dono)->put(route('agenda.situacao', $horario), ['status' => 'faltou'])->assertRedirect();
    expect($horario->refresh()->status)->toBe(StatusAgendamento::Faltou);

    $this->actingAs($dono)->put(route('agenda.situacao', $horario), ['status' => 'cancelado'])->assertForbidden();
});

it('remarca arrastando pela tela, devolve a regra no campo hora e barra quem só vê', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    $horario = Agendamento::factory()->for($this->barbeiro)->create([
        'inicio' => CarbonImmutable::parse('2026-09-16 10:00', 'America/Sao_Paulo')->utc(),
        'fim' => CarbonImmutable::parse('2026-09-16 11:00', 'America/Sao_Paulo')->utc(),
    ]);

    $this->actingAs($atendente)->put(route('agenda.remarcar', $horario), ['profissional_id' => $this->barbeiro->id, 'data' => '2026-09-16', 'hora' => '15:00'])
        ->assertRedirect(route('agenda.index', ['data' => '2026-09-16']))
        ->assertInertiaFlash('toast.message', 'Horário remarcado para 15:00.');
    expect($horario->refresh()->fim->setTimezone('America/Sao_Paulo')->format('H:i'))->toBe('16:00');

    $this->actingAs($atendente)->from(route('agenda.index'))->put(route('agenda.remarcar', $horario), ['profissional_id' => $this->barbeiro->id, 'data' => '2026-09-16', 'hora' => '18:30'])
        ->assertSessionHasErrors(['hora' => 'Fora do horário de trabalho (09:00 às 19:00).']);
    $this->actingAs($atendente)->put(route('agenda.remarcar', $horario), ['hora' => '25:00'])
        ->assertSessionHasErrors(['profissional_id', 'data', 'hora']);
    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->put(route('agenda.remarcar', $horario), ['profissional_id' => $this->barbeiro->id, 'data' => '2026-09-16', 'hora' => '17:00'])
        ->assertForbidden();
});

it('deixa o barbeiro marcar e mexer só na própria coluna, barra quem não é da equipe e valida a entrada', function () {
    $outro = usuarioDaEquipe(Papel::Barbeiro);
    $dele = User::factory()->create();
    $this->barbeiro->update(['user_id' => $dele->id]);
    $marcacao = fn (string $hora) => [
        'chave_idempotencia' => (string) Str::uuid(),
        'profissional_id' => $this->barbeiro->id,
        'data' => '2026-09-16',
        'hora' => $hora,
        'servicos' => [$this->servico->id],
        'cliente_novo' => ['nome' => 'Rafa', 'aniversario' => '18/09'],
    ];

    $this->actingAs($dele)->get(route('agenda.index'))
        ->assertInertia(fn (Assert $page) => $page->where('podeMarcar', true)->where('soNaColuna', $this->barbeiro->id));
    $this->actingAs($dele)->post(route('agenda.marcar'), $marcacao('14:00'))->assertSessionHasNoErrors();
    $horario = Agendamento::query()->sole();
    $this->actingAs($dele)->put(route('agenda.remarcar', $horario), ['profissional_id' => $outro->profissional?->id, 'data' => '2026-09-16', 'hora' => '15:00'])
        ->assertForbidden();
    $this->actingAs($dele)->put(route('agenda.situacao', $horario), ['status' => 'faltou'])->assertRedirect();

    $this->actingAs($outro)->post(route('agenda.marcar'), $marcacao('15:00'))->assertForbidden();
    $this->actingAs($outro)->put(route('agenda.situacao', Agendamento::factory()->for($this->barbeiro)->create()), ['status' => 'faltou'])->assertForbidden();
    $this->actingAs(User::factory()->create())->get(route('agenda.index'))->assertForbidden();
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->get(route('agenda.index'))
        ->assertInertia(fn (Assert $page) => $page->where('soNaColuna', null));

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->post(route('agenda.marcar'), ['hora' => '25:00', 'servicos' => []])
        ->assertSessionHasErrors(['chave_idempotencia', 'profissional_id', 'data', 'hora', 'servicos' => 'Escolha ao menos um serviço.']);
});

it('cadastra o cliente novo ao marcar e mostra o nome com o aniversário da semana na grade', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);

    $this->actingAs($atendente)->post(route('agenda.marcar'), [
        'chave_idempotencia' => (string) Str::uuid(),
        'profissional_id' => $this->barbeiro->id,
        'data' => '2026-09-16',
        'hora' => '14:00',
        'servicos' => [$this->servico->id],
        'cliente_novo' => ['nome' => '  Rafa   Mendes ', 'aniversario' => '18/09', 'telefone' => '(61) 99812-3344', 'cidade' => 'Planaltina'],
    ])->assertSessionHasNoErrors();

    expect(Cliente::query()->sole())
        ->nome->toBe('Rafa Mendes')
        ->aniversario->toBe('09-18')
        ->telefone->toBe('+5561998123344')
        ->cidade->toBe('Planaltina');

    $this->actingAs($atendente)->get(route('agenda.index', ['data' => '2026-09-16']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('agenda.horarios.0.cliente', 'Rafa Mendes')
            ->where('agenda.horarios.0.aniversarioNaSemana', true)
            ->reloadOnly('clientes', fn (Assert $recarga) => $recarga->where('clientes.0.aniversario', '18/09')));
});

it('valida o cliente novo da marcação com as mensagens da tela', function () {
    Cliente::factory()->create(['telefone' => '+5561998123344']);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->post(route('agenda.marcar'), [
        'chave_idempotencia' => (string) Str::uuid(),
        'profissional_id' => $this->barbeiro->id,
        'data' => '2026-09-16',
        'hora' => '14:00',
        'servicos' => [$this->servico->id],
        'cliente_novo' => ['nome' => ' ', 'aniversario' => '30/02', 'telefone' => '61 99812 3344'],
    ])->assertSessionHasErrors([
        'cliente_novo.nome' => 'Escreva o nome do cliente novo.',
        'cliente_novo.aniversario' => 'Informe o aniversário como 22/09 ou 22/09/1995.',
        'cliente_novo.telefone' => 'Este telefone já é de outro cliente.',
    ]);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->post(route('agenda.marcar'), [
        'chave_idempotencia' => (string) Str::uuid(),
        'profissional_id' => $this->barbeiro->id,
        'data' => '2026-09-16',
        'hora' => '14:00',
        'servicos' => [$this->servico->id],
        'cliente_novo' => ['nome' => 'Rafa', 'aniversario' => 'amanhã'],
    ])->assertSessionHasErrors(['cliente_novo.aniversario']);

    expect(Agendamento::query()->count())->toBe(0);
});

it('marca com cliente novo sem aniversário, que é opcional na agenda', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->post(route('agenda.marcar'), [
        'chave_idempotencia' => (string) Str::uuid(),
        'profissional_id' => $this->barbeiro->id,
        'data' => '2026-09-16',
        'hora' => '14:00',
        'servicos' => [$this->servico->id],
        'cliente_novo' => ['nome' => 'Rafa', 'aniversario' => '', 'telefone' => ''],
    ])->assertSessionHasNoErrors();

    expect(Cliente::query()->sole())->nome->toBe('Rafa')->aniversario->toBeNull()
        ->and(Agendamento::query()->sole()->cliente_id)->toBe(Cliente::query()->sole()->id);
});

it('salva sozinho o cliente só com o nome digitado na busca', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->post(route('agenda.marcar'), [
        'chave_idempotencia' => (string) Str::uuid(),
        'profissional_id' => $this->barbeiro->id,
        'data' => '2026-09-16',
        'hora' => '14:00',
        'servicos' => [$this->servico->id],
        'cliente_novo' => ['nome' => 'Rafa'],
    ])->assertSessionHasNoErrors();

    expect(Cliente::query()->sole())->nome->toBe('Rafa')->telefone->toBeNull()
        ->and(Agendamento::query()->sole()->cliente_id)->toBe(Cliente::query()->sole()->id);
});
