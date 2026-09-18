<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Controllers\Caixa\AtendimentoController;
use App\Http\Requests\Caixa\RegistrarAtendimentoRequest;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Models\Cliente;
use App\Models\EstiloDeCorte;
use App\Models\Profissional;
use App\Models\Servico;
use App\Policies\CaixaPolicy;
use App\Queries\Caixa\CaixaDoDiaQuery;
use App\Queries\Caixa\OpcoesDeAtendimentoQuery;
use App\Queries\Cardapio\CortesParaEscolherQuery;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

covers(AtendimentoController::class, RegistrarAtendimentoRequest::class, CaixaPolicy::class, CaixaDoDiaQuery::class, OpcoesDeAtendimentoQuery::class, CortesParaEscolherQuery::class);

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-09-16 15:00:00', 'America/Sao_Paulo')));

/**
 * @return array<string, mixed>
 */
function lancamento(array $campos = []): array
{
    return [
        'chave_idempotencia' => (string) Str::uuid(),
        'profissional_id' => Profissional::factory()->create(['nome' => 'Eduardo', 'papel' => Papel::Barbeiro])->id,
        'servicos' => [servicoDoLancamento('Corte militar', '30.00'), servicoDoLancamento('Barba', '15.00')],
        'valor' => '30,00',
        'forma_pagamento' => 'pix',
        'caixinha' => '',
        'cliente_id' => '',
        ...$campos,
    ];
}

function servicoDoLancamento(string $nome, string $preco): string
{
    return (Servico::query()->where('nome', $nome)->first() ?? Servico::factory()->create(['nome' => $nome, 'preco' => $preco]))->id;
}

it('registra o atendimento no caixa aberto e mostra na lista de hoje', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    $caixa = Caixa::factory()->create(['data' => '2026-09-16']);
    $cliente = Cliente::factory()->create(['nome' => 'Ana']);

    $this->actingAs($atendente)->post(route('caixa.atendimentos.store', $caixa), lancamento())->assertRedirect(route('caixa.index'));
    $this->travel(5)->minutes();
    $this->actingAs($atendente)->post(route('caixa.atendimentos.store', $caixa), lancamento(['cliente_id' => $cliente->id, 'valor' => '1.234,56', 'caixinha' => '5']))->assertSessionHasNoErrors();

    expect(Atendimento::query()->sum('valor'))->toEqual('1264.56');

    $this->actingAs($atendente)->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('opcoesDeAtendimento.barbeiros')
            ->has('caixa.atendimentosDeHoje', 2)
            ->where('caixa.atendimentosDeHoje.1.servicos', 'Barba + Corte militar')
            ->where('caixa.atendimentosDeHoje.1.cliente', 'Sem cadastro')
            ->where('caixa.atendimentosDeHoje.1.valorCentavos', 3000)
            ->where('caixa.atendimentosDeHoje.1.formaPagamento', 'pix')
            ->where('caixa.atendimentosDeHoje.1.barbeiro', 'Eduardo'));
});

it('lança sem horário marcado com o corte do cardápio, oferece os cortes ativos e recusa corte fora da vitrine', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    $caixa = Caixa::factory()->create(['data' => '2026-09-16']);
    $lowFade = EstiloDeCorte::factory()->create(['nome' => 'Low fade', 'servico_id' => servicoDoLancamento('Corte militar', '30.00')]);
    $inativo = EstiloDeCorte::factory()->inativo()->create(['nome' => 'Moicano']);

    $this->actingAs($atendente)->post(route('caixa.atendimentos.store', $caixa), lancamento(['estilo_de_corte_id' => $lowFade->id]))->assertSessionHasNoErrors();
    $this->actingAs($atendente)->post(route('caixa.atendimentos.store', $caixa), lancamento(['estilo_de_corte_id' => $inativo->id]))
        ->assertSessionHasErrors(['estilo_de_corte_id' => 'O corte escolhido não existe ou está inativo.']);

    expect(Atendimento::query()->sole()->estilo_de_corte_id)->toBe($lowFade->id);
    $this->actingAs($atendente)->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('caixa.atendimentosDeHoje.0.corte', 'Low fade')
            ->has('opcoesDeAtendimento.cortes', 1)
            ->where('opcoesDeAtendimento.cortes.0.nome', 'Low fade')
            ->where('opcoesDeAtendimento.cortes.0.servicoId', $lowFade->servico_id));
});

it('só deixa dono e atendente lançarem no caixa de hoje aberto; dia passado do mês, só o dono', function () {
    $hoje = Caixa::factory()->create(['data' => '2026-09-16']);

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->post(route('caixa.atendimentos.store', $hoje), lancamento())->assertForbidden();
    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->get(route('caixa.index'))->assertInertia(fn (Assert $page) => $page->where('opcoesDeAtendimento', null));
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->post(route('caixa.atendimentos.store', Caixa::factory()->create(['data' => '2026-09-15'])), lancamento())->assertForbidden();
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->post(route('caixa.atendimentos.store', Caixa::factory()->create(['data' => '2026-08-31'])), lancamento())->assertForbidden();
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->post(route('caixa.atendimentos.store', Caixa::factory()->fechado()->create(['data' => '2026-09-14'])), lancamento())->assertForbidden();

    expect(Atendimento::query()->count())->toBe(0);
});

it('recusa lançamento sem serviço, com valor inválido ou barbeiro inativo', function () {
    $caixa = Caixa::factory()->create(['data' => '2026-09-16']);

    $this->actingAs(usuarioDaEquipe(Papel::Dono))
        ->post(route('caixa.atendimentos.store', $caixa), lancamento([
            'servicos' => [],
            'valor' => 'trinta',
            'forma_pagamento' => 'cheque',
            'profissional_id' => Profissional::factory()->create(['ativo' => false])->id,
        ]))
        ->assertSessionHasErrors(['servicos', 'valor', 'forma_pagamento', 'profissional_id']);
});

it('lança o exemplo do Eduardo com desconto somando exatamente o valor no pivot', function () {
    $caixa = Caixa::factory()->create(['data' => '2026-09-16']);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->post(route('caixa.atendimentos.store', $caixa), lancamento())->assertSessionHasNoErrors();

    $atendimento = Atendimento::query()->with('servicos', 'profissional')->sole();

    expect($atendimento)
        ->valor->toBe('30.00')
        ->profissional->nome->toBe('Eduardo')
        ->and($atendimento->servicos->mapWithKeys(fn (Servico $servico): array => [$servico->nome => $servico->pivot->preco])->all())
        ->toEqual(['Corte militar' => '20.00', 'Barba' => '10.00']);
});

it('não duplica o atendimento quando o mesmo envio chega duas vezes', function () {
    $caixa = Caixa::factory()->create(['data' => '2026-09-16']);
    $dados = lancamento();
    $atendente = usuarioDaEquipe(Papel::Atendente);

    $this->actingAs($atendente)->post(route('caixa.atendimentos.store', $caixa), $dados)->assertRedirect(route('caixa.index'));
    $this->actingAs($atendente)->post(route('caixa.atendimentos.store', $caixa), $dados)->assertRedirect(route('caixa.index'));

    expect(Atendimento::query()->count())->toBe(1);
});

it('recusa lançamento no caixa de hoje já fechado', function () {
    $caixa = Caixa::factory()->fechado()->create(['data' => '2026-09-16']);

    $this->actingAs(usuarioDaEquipe(Papel::Dono))->post(route('caixa.atendimentos.store', $caixa), lancamento())->assertForbidden();

    expect(Atendimento::query()->count())->toBe(0);
});
