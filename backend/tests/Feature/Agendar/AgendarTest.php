<?php

declare(strict_types=1);

use App\Enums\OrigemAgendamento;
use App\Http\Controllers\Agendar\AgendarController;
use App\Http\Requests\Agendar\AgendarPeloLinkRequest;
use App\Http\Requests\Agendar\VerHorariosDoLinkRequest;
use App\Models\Agendamento;
use App\Models\HorarioTrabalho;
use App\Models\Profissional;
use App\Models\Servico;
use App\Queries\Agendar\PaginaDeAgendarQuery;
use App\Queries\Agendar\ResumoDoAgendamentoQuery;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

covers(
    AgendarController::class,
    VerHorariosDoLinkRequest::class,
    AgendarPeloLinkRequest::class,
    PaginaDeAgendarQuery::class,
    ResumoDoAgendamentoQuery::class,
);

/**
 * @return array<string, mixed>
 */
function formularioDoLink(Profissional $barbeiro, Servico $servico, array $mudancas = []): array
{
    return [
        'chave_idempotencia' => (string) Str::uuid(),
        'nome' => '  Rikelme   Souza ',
        'telefone' => '(61) 99999-8888',
        'profissional_id' => $barbeiro->id,
        'data' => '2026-09-17',
        'hora' => '10:00',
        'servicos' => [$servico->id],
        ...$mudancas,
    ];
}

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 10:00', 'America/Sao_Paulo'));
    $this->barbeiro = Profissional::factory()->create(['nome' => 'Eduardo']);
    HorarioTrabalho::factory()->for($this->barbeiro)->create(['dia_semana' => 4]);
    HorarioTrabalho::factory()->for($this->barbeiro)->create(['dia_semana' => 2]);
    Profissional::factory()->create(['nome' => 'Atendente', 'faz_atendimento' => false]);
    $this->servico = Servico::factory()->create(['nome' => 'Cabelo', 'duracao_min' => 60, 'preco' => '30.00']);
    Servico::factory()->create(['ativo' => false]);
});

it('abre sem login com barbeiros, serviços ativos e os 14 dias, e lista horários só quando pedido', function () {
    $this->get(route('agendar.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('agendar/index')
            ->has('pagina.barbeiros', 1)
            ->where('pagina.barbeiros.0.nome', 'Eduardo')
            ->where('pagina.barbeiros.0.diasDaSemana', [2, 4])
            ->has('pagina.servicos', 1)
            ->where('pagina.servicos.0.precoCentavos', 3000)
            ->has('pagina.dias', 14)
            ->missing('horarios'));

    $this->get(route('agendar.index', ['barbeiro' => $this->barbeiro->id, 'dia' => '2026-09-17', 'servicos' => [$this->servico->id]]))
        ->assertInertia(fn (Assert $page) => $page
            ->missing('horarios')
            ->reloadOnly('horarios', fn (Assert $recarga) => $recarga->where('horarios', [
                '09:00', '09:15', '09:30', '09:45', '10:00', '10:15', '10:30', '10:45',
                '11:00', '11:15', '11:30', '11:45', '12:00', '12:15', '12:30', '12:45',
                '13:00', '13:15', '13:30', '13:45', '14:00', '14:15', '14:30', '14:45',
                '15:00', '15:15', '15:30', '15:45', '16:00', '16:15', '16:30', '16:45',
                '17:00', '17:15', '17:30', '17:45', '18:00',
            ])));
});

it('marca pelo link, entra na agenda como vindo do link e devolve o resumo', function () {
    $this->post(route('agendar.marcar'), formularioDoLink($this->barbeiro, $this->servico))
        ->assertRedirect(route('agendar.index'))
        ->assertInertiaFlash('agendado', [
            'cliente' => 'Rikelme Souza',
            'barbeiro' => 'Eduardo',
            'data' => '2026-09-17',
            'hora' => '10:00',
            'servicos' => 'Cabelo',
        ]);

    $agendamento = Agendamento::query()->sole();
    expect($agendamento->origem)->toBe(OrigemAgendamento::Link)
        ->and($agendamento->cliente?->telefone)->toBe('+5561999998888');

    $this->actingAs(usuarioDaEquipe())->get(route('agenda.index', ['data' => '2026-09-17']))
        ->assertInertia(fn (Assert $page) => $page->where('agenda.horarios.0.origem', 'link'));
});

it('valida o formulário com mensagens em português', function () {
    $this->from(route('agendar.index'))
        ->post(route('agendar.marcar'), formularioDoLink($this->barbeiro, $this->servico, ['telefone' => '9999', 'servicos' => [], 'nome' => '']))
        ->assertRedirect(route('agendar.index'))
        ->assertSessionHasErrors([
            'telefone' => 'Informe o WhatsApp com DDD, como (61) 99999-8888.',
            'servicos' => 'Escolha ao menos um serviço.',
            'nome',
        ]);
});

it('devolve a recusa da agenda no campo hora', function () {
    $this->from(route('agendar.index'))
        ->post(route('agendar.marcar'), formularioDoLink($this->barbeiro, $this->servico, ['hora' => '18:30']))
        ->assertSessionHasErrors(['hora' => 'Fora do horário de trabalho (09:00 às 19:00).']);
});

it('limita as tentativas do mesmo telefone', function () {
    foreach (range(1, 8) as $tentativa) {
        $this->post(route('agendar.marcar'), formularioDoLink($this->barbeiro, $this->servico, ['hora' => '18:30']));
    }

    $this->from(route('agendar.index'))
        ->post(route('agendar.marcar'), formularioDoLink($this->barbeiro, $this->servico))
        ->assertSessionHasErrors(['hora' => 'Muitas tentativas de marcar. Tente de novo mais tarde ou chame a barbearia no WhatsApp.']);
    expect(Agendamento::query()->count())->toBe(0);
});
