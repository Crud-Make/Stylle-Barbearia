<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Controllers\Indicacoes\IndicacaoController;
use App\Http\Requests\Indicacoes\ApagarIndicacaoRequest;
use App\Http\Requests\Indicacoes\RegistrarIndicacaoRequest;
use App\Models\Cliente;
use App\Models\Indicacao;
use App\Models\User;
use App\Policies\IndicacaoPolicy;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

covers(IndicacaoController::class, RegistrarIndicacaoRequest::class, ApagarIndicacaoRequest::class, IndicacaoPolicy::class);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-25 10:00', 'America/Sao_Paulo'));
    $this->anderson = Cliente::factory()->create(['nome' => 'Anderson']);
});

it('registra a indicação feita por qualquer um da equipe', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->post(route('indicacoes.store'), [
        'chave_idempotencia' => (string) Str::uuid(),
        'cliente_id' => $this->anderson->id,
        'indicado_nome' => '  Bruno   Souza ',
    ])->assertRedirect()->assertSessionHasNoErrors();

    expect(Indicacao::query()->sole())
        ->cliente_id->toBe($this->anderson->id)
        ->indicado_nome->toBe('Bruno Souza')
        ->data->toDateString()->toBe('2026-09-25');
});

it('cobra quem indicou e quem foi indicado', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->post(route('indicacoes.store'), [
        'chave_idempotencia' => (string) Str::uuid(),
        'cliente_id' => '',
        'indicado_nome' => ' ',
    ])->assertSessionHasErrors([
        'cliente_id' => 'Escolha o cliente que indicou.',
        'indicado_nome' => 'Informe o nome de quem foi indicado.',
    ]);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->post(route('indicacoes.store'), [
        'chave_idempotencia' => (string) Str::uuid(),
        'cliente_id' => $this->anderson->id,
        'indicado_nome' => str_repeat('a', 256),
    ])->assertSessionHasErrors(['indicado_nome' => 'O campo nome do indicado não pode ter mais de 255 caracteres.']);

    expect(Indicacao::query()->count())->toBe(0);
});

it('recusa quem não é da equipe', function () {
    $this->actingAs(User::factory()->create())->post(route('indicacoes.store'), [
        'chave_idempotencia' => (string) Str::uuid(),
        'cliente_id' => $this->anderson->id,
        'indicado_nome' => 'Bruno',
    ])->assertForbidden();
});

it('deixa só o dono apagar uma indicação', function () {
    $indicacao = Indicacao::factory()->for($this->anderson)->create();

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->delete(route('indicacoes.destroy', $indicacao))
        ->assertForbidden();
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->delete(route('indicacoes.destroy', $indicacao))
        ->assertRedirect();

    expect(Indicacao::query()->count())->toBe(0);
});

it('mostra o ranking de indicação do mês na tela do ranking', function () {
    Indicacao::factory()->for($this->anderson)->create(['data' => '2026-09-10', 'indicado_nome' => 'Bruno']);

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->get(route('barbeiros.ranking'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('indicacoes.mes', '2026-09')
            ->where('indicacoes.ranking.0.nome', 'Anderson')
            ->where('indicacoes.ranking.0.pontos', 10)
            ->where('indicacoes.indicacoes.0.indicadoNome', 'Bruno')
            ->where('podeApagarIndicacao', false));
});
