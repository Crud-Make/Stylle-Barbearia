<?php

declare(strict_types=1);

use App\Actions\Caixa\RegistrarAtendimento;
use App\Data\Caixa\RegistrarAtendimentoData;
use App\Enums\FormaPagamento;
use App\Models\Atendimento;
use App\Models\EstiloDeCorte;
use App\Models\Profissional;
use App\Models\Servico;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;

covers(RegistrarAtendimento::class);

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-09-16 21:30:00', 'America/Sao_Paulo')));

/**
 * @param  list<string>  $servicos
 */
function dadosDeAtendimento(array $servicos, string $valor, ?string $chave = null): RegistrarAtendimentoData
{
    return new RegistrarAtendimentoData(
        chaveIdempotencia: $chave ?? (string) Str::uuid(),
        profissionalId: Profissional::factory()->create()->id,
        servicoIds: $servicos,
        valor: $valor,
        formaPagamento: FormaPagamento::Pix,
        caixinha: '5.00',
        clienteId: null,
        observacao: 'Cliente novo',
    );
}

/**
 * @return array<string, string>
 */
function precosNoPivot(Atendimento $atendimento): array
{
    return $atendimento->servicos()->get()->mapWithKeys(fn (Servico $servico): array => [$servico->nome => $servico->pivot->preco])->all();
}

it('lança o atendimento de hoje em São Paulo com o preço da tabela congelado', function () {
    $corte = Servico::factory()->create(['nome' => 'Corte militar', 'preco' => '30.00']);
    $barba = Servico::factory()->create(['nome' => 'Barba', 'preco' => '30.00']);

    $atendimento = app(RegistrarAtendimento::class)->handle(dadosDeAtendimento([$corte->id, $barba->id], '60.00'));
    $corte->update(['preco' => '40.00']);

    expect($atendimento->refresh())
        ->data->toDateString()->toBe('2026-09-16')
        ->hora->toStartWith('21:30')
        ->valor->toBe('60.00')
        ->caixinha->toBe('5.00')
        ->forma_pagamento->toBe(FormaPagamento::Pix)
        ->observacao->toBe('Cliente novo')
        ->and(precosNoPivot($atendimento))->toEqual(['Corte militar' => '30.00', 'Barba' => '30.00']);
});

it('guarda o corte do cardápio feito no atendimento', function () {
    $estilo = EstiloDeCorte::factory()->create();
    $dados = dadosDeAtendimento([$estilo->servico_id], '35.00');

    $atendimento = app(RegistrarAtendimento::class)->handle(new RegistrarAtendimentoData(
        $dados->chaveIdempotencia, $dados->profissionalId, $dados->servicoIds, $dados->valor, $dados->formaPagamento, $dados->caixinha, null, null, $estilo->id,
    ));

    expect($atendimento->refresh()->estilo_de_corte_id)->toBe($estilo->id);
});

it('distribui o desconto na proporção dos preços com os centavos no último serviço', function (array $tabela, string $cobrado, array $esperado) {
    $ids = array_map(fn (string $nome, string $preco): string => Servico::factory()->create(['nome' => $nome, 'preco' => $preco])->id, array_keys($tabela), $tabela);

    $atendimento = app(RegistrarAtendimento::class)->handle(dadosDeAtendimento($ids, $cobrado));

    expect(precosNoPivot($atendimento))->toEqual($esperado);
})->with([
    'metade em cada' => [['Corte' => '30.00', 'Barba' => '30.00'], '50.00', ['Corte' => '25.00', 'Barba' => '25.00']],
    'proporcional' => [['Corte' => '35.00', 'Pezinho' => '15.00'], '30.00', ['Corte' => '21.00', 'Pezinho' => '9.00']],
    'centavos no último' => [['A' => '10.00', 'B' => '10.00', 'C' => '10.00'], '10.00', ['A' => '3.33', 'B' => '3.33', 'C' => '3.34']],
    'tabela zerada' => [['A' => '0.00', 'B' => '0.00'], '20.00', ['A' => '0.00', 'B' => '20.00']],
]);

it('devolve o atendimento já lançado quando a chave se repete (duplo clique)', function () {
    $servico = Servico::factory()->create();
    $chave = (string) Str::uuid();

    $primeiro = app(RegistrarAtendimento::class)->handle(dadosDeAtendimento([$servico->id], '35.00', $chave));
    $segundo = app(RegistrarAtendimento::class)->handle(dadosDeAtendimento([$servico->id], '99.00', $chave));

    expect($segundo->id)->toBe($primeiro->id)
        ->and(Atendimento::query()->count())->toBe(1);
});

it('sem combo, um atendimento de R$ 0 (cortesia) mantém a forma escolhida', function () {
    $corte = Servico::factory()->create(['preco' => '30.00']);

    $atendimento = app(RegistrarAtendimento::class)->handle(dadosDeAtendimento([$corte->id], '0.00'));

    expect($atendimento->refresh()->forma_pagamento)->toBe(FormaPagamento::Pix)
        ->and($atendimento->valor)->toBe('0.00');
});

it('lançado depois, no caixa de um dia passado, fica sem hora', function () {
    $corte = Servico::factory()->create(['preco' => '30.00']);
    $base = dadosDeAtendimento([$corte->id], '30.00');
    $dados = new RegistrarAtendimentoData(...[...get_object_vars($base), 'data' => '2026-09-15']);

    $atendimento = app(RegistrarAtendimento::class)->handle($dados);

    expect($atendimento->refresh()->hora)->toBeNull()
        ->and($atendimento->data->toDateString())->toBe('2026-09-15');
});
