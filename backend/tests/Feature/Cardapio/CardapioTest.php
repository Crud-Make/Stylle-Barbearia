<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Controllers\Cardapio\CardapioController;
use App\Http\Controllers\Cardapio\EscolhaDeCorteController;
use App\Http\Requests\Agenda\MarcarHorarioRequest;
use App\Http\Requests\Cardapio\EscolherCorteRequest;
use App\Http\Requests\Cardapio\SalvarEstiloDeCorteRequest;
use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\EstiloDeCorte;
use App\Models\HorarioTrabalho;
use App\Models\Profissional;
use App\Models\Servico;
use App\Policies\AgendamentoPolicy;
use App\Policies\EstiloDeCortePolicy;
use App\Queries\Agenda\AgendaDoDiaQuery;
use App\Queries\Cardapio\CardapioQuery;
use App\Queries\Cardapio\CortesParaEscolherQuery;
use App\Queries\Cardapio\HorarioEscolhendoCorteQuery;
use App\Support\Fotos;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

covers(
    CardapioController::class,
    EscolhaDeCorteController::class,
    SalvarEstiloDeCorteRequest::class,
    EscolherCorteRequest::class,
    EstiloDeCortePolicy::class,
    AgendamentoPolicy::class,
    CardapioQuery::class,
    HorarioEscolhendoCorteQuery::class,
    AgendaDoDiaQuery::class,
    CortesParaEscolherQuery::class,
    MarcarHorarioRequest::class,
);

beforeEach(function () {
    discoDeFotosFalso();
    $this->servico = Servico::factory()->create(['nome' => 'Corte', 'preco' => '35.00', 'duracao_min' => 40]);
});

it('mostra a vitrine: dono vê os inativos e gerencia, barbeiro só vê os ativos', function () {
    EstiloDeCorte::factory()->for($this->servico)->create(['nome' => 'Low fade', 'foto_path' => 'cardapio/low.png']);
    EstiloDeCorte::factory()->for($this->servico)->inativo()->create(['nome' => 'Moicano']);

    $this->actingAs(usuarioDaEquipe(Papel::Dono))->get(route('cardapio.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('cardapio/index')
            ->where('podeGerenciar', true)
            ->where('horario', null)
            ->has('cardapio.estilos', 2)
            ->where('cardapio.estilos.0.nome', 'Low fade')
            ->where('cardapio.estilos.0.precoCentavos', 3500)
            ->where('cardapio.estilos.0.duracaoMin', 40)
            ->where('cardapio.estilos.0.fotoUrl', Fotos::url('cardapio/low.png'))
            ->where('cardapio.servicos.0.nome', 'Corte'));

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->get(route('cardapio.index'))
        ->assertInertia(fn (Assert $page) => $page->where('podeGerenciar', false)->has('cardapio.estilos', 1));
});

it('dono cadastra com foto e edita; valida a foto e barra quem não é dono', function () {
    $dono = usuarioDaEquipe(Papel::Dono);
    $dados = ['nome' => 'Low fade', 'descricao' => 'Degradê baixo', 'categoria' => 'degrade', 'servico_id' => $this->servico->id, 'ativo' => '1'];

    $this->actingAs($dono)->post(route('cardapio.store'), $dados + ['foto' => fotoDeTeste('png')])
        ->assertRedirect(route('cardapio.index'));
    $estilo = EstiloDeCorte::query()->sole();
    expect(Fotos::disco()->exists((string) $estilo->foto_path))->toBeTrue();

    $this->actingAs($dono)->put(route('cardapio.update', $estilo), ['ativo' => '0', 'categoria' => 'social'] + $dados)->assertRedirect();
    expect($estilo->refresh()->ativo)->toBeFalse()->and($estilo->categoria->value)->toBe('social');

    $this->actingAs($dono)->post(route('cardapio.store'), ['nome' => 'Low fade', 'foto' => fotoDeTeste('pdf')])
        ->assertSessionHasErrors(['nome' => 'Este nome já está em uso.', 'categoria', 'servico_id', 'foto' => 'A foto deve ser uma imagem JPG, PNG ou WebP.']);
    $this->actingAs($dono)->post(route('cardapio.store'), ['foto' => fotoDeTeste('png', 2049)] + $dados)
        ->assertSessionHasErrors(['foto' => 'A foto deve ter no máximo 2 MB.']);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->post(route('cardapio.store'), $dados)->assertForbidden();
    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->put(route('cardapio.update', $estilo), $dados)->assertForbidden();
});

it('abre a vitrine para um horário, grava o corte escolhido e mostra na agenda', function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 08:00', 'America/Sao_Paulo'));
    $atendente = usuarioDaEquipe(Papel::Atendente);
    $estilo = EstiloDeCorte::factory()->for($this->servico)->create(['nome' => 'Low fade', 'foto_path' => 'cardapio/low.png']);
    $horario = Agendamento::factory()
        ->for(Profissional::factory()->create(['nome' => 'Eduardo']))
        ->for(Cliente::factory()->create(['nome' => 'Adriel']))
        ->create(['inicio' => CarbonImmutable::parse('2026-09-16 10:30', 'America/Sao_Paulo')->utc(), 'fim' => CarbonImmutable::parse('2026-09-16 11:00', 'America/Sao_Paulo')->utc()]);

    $this->actingAs($atendente)->get(route('agenda.corte.edit', $horario))
        ->assertInertia(fn (Assert $page) => $page
            ->component('cardapio/index')
            ->where('podeGerenciar', false)
            ->where('horario', ['id' => $horario->id, 'data' => '2026-09-16', 'hora' => '10:30', 'cliente' => 'Adriel', 'barbeiro' => 'Eduardo', 'estiloDeCorteId' => null]));

    $this->actingAs($atendente)->put(route('agenda.corte.update', $horario), ['estilo_de_corte_id' => $estilo->id])
        ->assertRedirect(route('agenda.index', ['data' => '2026-09-16']))
        ->assertInertiaFlash('toast.message', 'Corte escolhido: Low fade.');

    $this->actingAs($atendente)->get(route('agenda.index', ['data' => '2026-09-16']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('agenda.horarios.0.corte', 'Low fade')
            ->where('agenda.horarios.0.corteFotoUrl', Fotos::url('cardapio/low.png')));

    $this->actingAs($atendente)->put(route('agenda.corte.update', $horario), ['estilo_de_corte_id' => null])
        ->assertInertiaFlash('toast.message', 'Escolha de corte removida.');
    expect($horario->refresh()->estilo_de_corte_id)->toBeNull();
});

it('marca o horário já com o corte do cardápio e oferece os cortes ativos na agenda', function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 08:00', 'America/Sao_Paulo'));
    $barbeiro = Profissional::factory()->create();
    HorarioTrabalho::factory()->for($barbeiro)->create(['dia_semana' => 3]);
    $estilo = EstiloDeCorte::factory()->for($this->servico)->create(['nome' => 'Low fade']);
    EstiloDeCorte::factory()->inativo()->create();
    $marcacao = ['chave_idempotencia' => (string) Str::uuid(), 'profissional_id' => $barbeiro->id, 'data' => '2026-09-16', 'hora' => '14:00', 'servicos' => [$this->servico->id], 'estilo_de_corte_id' => $estilo->id];

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->post(route('agenda.marcar'), $marcacao)->assertSessionHasNoErrors();

    expect(Agendamento::query()->sole()->estilo_de_corte_id)->toBe($estilo->id);
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->get(route('agenda.index', ['data' => '2026-09-16']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('agenda.horarios.0.corte', 'Low fade')
            ->has('agenda.cortes', 1)
            ->where('agenda.cortes.0.servicoId', $this->servico->id));
});

it('deixa escolher o corte de horário já atendido', function () {
    $horario = Agendamento::factory()->atendido()->create();
    $estilo = EstiloDeCorte::factory()->create();

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->get(route('agenda.corte.edit', $horario))->assertOk();
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->put(route('agenda.corte.update', $horario), ['estilo_de_corte_id' => $estilo->id])->assertRedirect();

    expect($horario->refresh()->estilo_de_corte_id)->toBe($estilo->id);
});

it('barra barbeiro, horário cancelado e corte inativo na escolha', function () {
    $horario = Agendamento::factory()->create();
    $inativo = EstiloDeCorte::factory()->inativo()->create();

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->get(route('agenda.corte.edit', $horario))->assertForbidden();
    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->put(route('agenda.corte.update', $horario), ['estilo_de_corte_id' => null])->assertForbidden();
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->get(route('agenda.corte.edit', Agendamento::factory()->cancelado()->create()))->assertForbidden();
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->put(route('agenda.corte.update', $horario), ['estilo_de_corte_id' => $inativo->id])
        ->assertSessionHasErrors(['estilo_de_corte_id' => 'O corte escolhido não existe ou está inativo.']);
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->put(route('agenda.corte.update', $horario), [])
        ->assertSessionHasErrors(['estilo_de_corte_id' => 'O campo corte deve ser enviado.']);
});
