<?php

declare(strict_types=1);

use App\Http\Controllers\Agendar\AgendarController;
use App\Http\Controllers\Agendar\PixDoLinkController;
use App\Jobs\GerarPixDoLink;
use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\HorarioTrabalho;
use App\Models\PagamentoDoLink;
use App\Models\Profissional;
use App\Models\Servico;
use App\Queries\Agendar\PixDoLinkQuery;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

covers(AgendarController::class, PixDoLinkController::class, PixDoLinkQuery::class);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 10:00', 'America/Sao_Paulo'));
    config(['pagamentos.no_link' => true]);
    $this->barbeiro = Profissional::factory()->create(['nome' => 'Eduardo']);
    HorarioTrabalho::factory()->for($this->barbeiro)->create(['dia_semana' => 4]);
    $this->servico = Servico::factory()->create(['nome' => 'Cabelo', 'duracao_min' => 30, 'preco' => '30.00']);
});

it('guarda o horário, manda gerar o Pix na fila e devolve o Pix para a tela', function () {
    Queue::fake();

    $this->post(route('agendar.marcar'), [
        'chave_idempotencia' => (string) Str::uuid(),
        'nome' => 'Thiago',
        'telefone' => '(61) 99999-8888',
        'profissional_id' => $this->barbeiro->id,
        'data' => '2026-09-17',
        'hora' => '10:00',
        'servicos' => [$this->servico->id],
    ])->assertRedirect(route('agendar.index'))
        ->assertInertiaFlash('pix.status', 'pendente')
        ->assertInertiaFlash('pix.valor', '30.00')
        ->assertInertiaFlash('pix.copiaECola', null)
        ->assertInertiaFlash('pix.horario.hora', '10:00')
        ->assertInertiaFlashMissing('agendado');

    $pagamento = PagamentoDoLink::query()->sole();
    Queue::assertPushed(GerarPixDoLink::class, fn (GerarPixDoLink $job): bool => $job->pagamentoId === $pagamento->id);
});

it('mostra a situação do Pix para a tela consultar, e o prazo vencido como expirado', function () {
    $pagamento = horarioGuardadoPeloLink($this->barbeiro);
    $pagamento->agendamento->update(['cliente_id' => Cliente::factory()->create(['nome' => 'Thiago'])->id]);

    $this->getJson(route('agendar.pix', $pagamento->id))
        ->assertOk()
        ->assertJson([
            'id' => $pagamento->id,
            'status' => 'pendente',
            'valor' => '45.00',
            'copiaECola' => $pagamento->pix_copia_e_cola,
            'horario' => ['cliente' => 'Thiago', 'barbeiro' => 'Eduardo', 'data' => '2026-09-17', 'hora' => '10:00'],
        ]);

    $this->travel(16)->minutes();

    $this->getJson(route('agendar.pix', $pagamento->id))->assertJsonPath('status', 'expirado');
    $this->getJson(route('agendar.pix', (string) Str::uuid()))->assertNotFound();
});

it('avisa a tela do link que o cliente paga no Pix', function () {
    $this->get(route('agendar.index'))->assertInertia(fn (Assert $page) => $page->where('pagina.pagarNoLink', true));

    config(['pagamentos.no_link' => false]);

    $this->get(route('agendar.index'))->assertInertia(fn (Assert $page) => $page->where('pagina.pagarNoLink', false));
});

it('mostra na agenda o horário esperando Pix com o prazo e o pago no link', function () {
    $guardado = horarioGuardadoPeloLink($this->barbeiro, '2026-09-17 10:00');
    $pago = PagamentoDoLink::factory()->pago()->create(['agendamento_id' => Agendamento::factory()->for($this->barbeiro)->create([
        'inicio' => CarbonImmutable::parse('2026-09-17 11:00', 'America/Sao_Paulo')->utc(),
        'fim' => CarbonImmutable::parse('2026-09-17 11:30', 'America/Sao_Paulo')->utc(),
    ])->id]);

    $this->actingAs(usuarioDaEquipe())->get(route('agenda.index', ['data' => '2026-09-17']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('agenda.horarios.0.id', $guardado->agendamento_id)
            ->where('agenda.horarios.0.status', 'aguardando_pagamento')
            ->where('agenda.horarios.0.reservadoAte', $guardado->agendamento->reservado_ate?->toIso8601String())
            ->where('agenda.horarios.0.pagoNoLink', false)
            ->where('agenda.horarios.1.id', $pago->agendamento_id)
            ->where('agenda.horarios.1.pagoNoLink', true));
});
