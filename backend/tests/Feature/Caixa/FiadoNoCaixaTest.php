<?php

declare(strict_types=1);

use App\Actions\Caixa\RegistrarAtendimento;
use App\Enums\FormaPagamento;
use App\Enums\Papel;
use App\Http\Requests\Caixa\RegistrarAtendimentoRequest;
use App\Http\Requests\Combos\VenderComboRequest;
use App\Http\Requests\Expositor\VenderDoExpositorRequest;
use App\Http\Requests\Loja\VenderDaLojaRequest;
use App\Models\Assinatura;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Models\Cliente;
use App\Models\Fiado;
use App\Models\Profissional;
use App\Models\Servico;
use App\Queries\Caixa\CaixaDoDiaQuery;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

covers(RegistrarAtendimento::class, RegistrarAtendimentoRequest::class, Atendimento::class);

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-09-26 15:00:00', 'America/Sao_Paulo')));

/**
 * @param  array<string, mixed>  $campos
 * @return array<string, mixed>
 */
function lancamentoFiado(array $campos = []): array
{
    return [
        'chave_idempotencia' => (string) Str::uuid(),
        'profissional_id' => Profissional::factory()->create(['nome' => 'Eduardo', 'papel' => Papel::Barbeiro])->id,
        'servicos' => [(Servico::query()->where('nome', 'Corte')->first() ?? Servico::factory()->create(['nome' => 'Corte', 'preco' => '30.00']))->id],
        'valor' => '30,00',
        'forma_pagamento' => 'fiado',
        'caixinha' => '',
        'cliente_id' => Cliente::factory()->create(['nome' => 'João'])->id,
        ...$campos,
    ];
}

it('lança o atendimento no fiado e abre a dívida do cliente com o valor e a data', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    $caixa = Caixa::factory()->create(['data' => '2026-09-26', 'aberto_por' => $atendente->id]);

    $this->actingAs($atendente)->post(route('caixa.atendimentos.store', $caixa), lancamentoFiado())
        ->assertSessionHasNoErrors();

    $atendimento = Atendimento::query()->sole();
    $fiado = Fiado::query()->sole();

    expect($atendimento->forma_pagamento)->toBe(FormaPagamento::Fiado)
        ->and($fiado->atendimento_id)->toBe($atendimento->id)
        ->and($fiado->cliente_id)->toBe($atendimento->cliente_id)
        ->and($fiado->valor)->toBe('30.00')
        ->and($fiado->data->toDateString())->toBe('2026-09-26')
        ->and($fiado->descricao)->toBe('Atendimento com Eduardo')
        ->and($fiado->estaQuitado())->toBeFalse();
});

it('também abre o fiado para o cliente novo digitado no caixa', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    $caixa = Caixa::factory()->create(['data' => '2026-09-26', 'aberto_por' => $atendente->id]);

    $this->actingAs($atendente)->post(route('caixa.atendimentos.store', $caixa), lancamentoFiado(['cliente_id' => '', 'cliente_novo' => 'Rikelme']))
        ->assertSessionHasNoErrors();

    expect(Fiado::query()->sole()->cliente?->nome)->toBe('Rikelme');
});

it('recusa o fiado sem cliente, com caixinha, sem valor ou junto com o plano', function (array $campos, string $campo, string $mensagem) {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    $caixa = Caixa::factory()->create(['data' => '2026-09-26', 'aberto_por' => $atendente->id]);

    $this->actingAs($atendente)->post(route('caixa.atendimentos.store', $caixa), lancamentoFiado($campos))
        ->assertSessionHasErrors([$campo => $mensagem]);

    expect(Atendimento::query()->count())->toBe(0)
        ->and(Fiado::query()->count())->toBe(0);
})->with([
    'sem cliente' => [['cliente_id' => ''], 'cliente_id', 'Inadimplente precisa do cliente: quem vai pagar depois.'],
    'com caixinha' => [['caixinha' => '5,00'], 'caixinha', 'Inadimplente não leva caixinha.'],
    'sem valor' => [['valor' => '0'], 'valor', 'Inadimplente precisa de um valor a receber.'],
    'com plano' => [fn () => ['assinatura_id' => Assinatura::factory()->create()->id], 'forma_pagamento', 'Inadimplente não vale junto com o plano.'],
]);

it('não aceita fiado na saída do caixa', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    $caixa = Caixa::factory()->create(['data' => '2026-09-26', 'aberto_por' => $atendente->id]);

    $this->actingAs($atendente)->post(route('caixa.saidas.store', $caixa), [
        'chave_idempotencia' => (string) Str::uuid(), 'descricao' => 'Luz', 'valor' => '10', 'categoria' => 'contas', 'forma_pagamento' => 'fiado',
    ])->assertSessionHasErrors('forma_pagamento');
});

it('não aceita fiado na loja, no combo nem no expositor', function (string $request) {
    $regras = ['forma_pagamento' => (new $request)->rules()['forma_pagamento']];

    expect(Validator::make(['forma_pagamento' => 'fiado'], $regras)->fails())->toBeTrue()
        ->and(Validator::make(['forma_pagamento' => 'pix'], $regras)->fails())->toBeFalse();
})->with([VenderDaLojaRequest::class, VenderComboRequest::class, VenderDoExpositorRequest::class]);

it('não deixa corrigir nem apagar o atendimento fiado pelo caixa', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    $caixa = Caixa::factory()->create(['data' => '2026-09-26', 'aberto_por' => $atendente->id]);
    $this->actingAs($atendente)->post(route('caixa.atendimentos.store', $caixa), lancamentoFiado());
    $atendimento = Atendimento::query()->sole();

    $this->actingAs($atendente)->delete(route('caixa.atendimentos.destroy', [$caixa, $atendimento]))->assertForbidden();
    $this->actingAs($atendente)->put(route('caixa.atendimentos.update', [$caixa, $atendimento]), lancamentoFiado(['forma_pagamento' => 'pix']))->assertForbidden();

    expect($atendimento->seCorrigeNoCaixa())->toBeFalse()
        ->and(Atendimento::factory()->create(['forma_pagamento' => FormaPagamento::Pix])->seCorrigeNoCaixa())->toBeTrue();
});

it('deixa o fiado fora do dinheiro do caixa e põe o fiado recebido nas entradas do dia', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);
    $caixa = Caixa::factory()->create(['data' => '2026-09-26', 'aberto_por' => $atendente->id, 'valor_abertura' => '50.00']);
    Atendimento::factory()->create(['data' => '2026-09-26', 'valor' => '40.00', 'forma_pagamento' => FormaPagamento::Pix]);
    $this->actingAs($atendente)->post(route('caixa.atendimentos.store', $caixa), lancamentoFiado());
    Fiado::factory()->create(['data' => '2026-09-20', 'valor' => '25.00', 'quitado_em' => '2026-09-26', 'forma_pagamento_quitacao' => FormaPagamento::Dinheiro]);
    Fiado::factory()->create(['data' => '2026-09-20', 'valor' => '99.00', 'quitado_em' => '2026-09-25', 'forma_pagamento_quitacao' => FormaPagamento::Pix]);

    $dia = app(CaixaDoDiaQuery::class)->handle(CarbonImmutable::parse('2026-09-26'));
    $entradas = collect($dia->entradas)->keyBy('forma');

    expect($entradas->keys()->all())->toBe(['pix', 'dinheiro', 'cartao'])
        ->and($entradas['pix']->totalCentavos)->toBe(4000)
        ->and($entradas['dinheiro']->fiadosRecebidosCentavos)->toBe(2500)
        ->and($entradas['dinheiro']->totalCentavos)->toBe(2500)
        ->and($dia->totalCentavos)->toBe(6500)
        ->and($dia->dinheiroEsperadoCentavos)->toBe(7500)
        ->and($dia->fiadoCentavos)->toBe(3000)
        ->and($dia->faturamentoCentavos)->toBe(7000)
        ->and($dia->atendimentos)->toBe(2)
        ->and($dia->atendimentosDePlano)->toBe(0);
});
