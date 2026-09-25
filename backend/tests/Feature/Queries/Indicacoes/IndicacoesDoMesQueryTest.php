<?php

declare(strict_types=1);

use App\Data\Indicacoes\ClienteNoRankingData;
use App\Models\Cliente;
use App\Models\Indicacao;
use App\Queries\Indicacoes\IndicacoesDoMesQuery;
use Carbon\CarbonImmutable;

covers(IndicacoesDoMesQuery::class);

it('ordena os clientes pelos pontos do mês, com 10 por indicação, e soma o total acumulado', function () {
    $anderson = Cliente::factory()->create(['nome' => 'Anderson']);
    $gustavo = Cliente::factory()->create(['nome' => 'Gustavo']);
    $bia = Cliente::factory()->create(['nome' => 'Bia']);
    $indicar = fn (Cliente $quem, string $data, string $nome = 'Fulano') => Indicacao::factory()
        ->for($quem)->create(['data' => $data, 'indicado_nome' => $nome]);

    $indicar($anderson, '2026-09-02', 'Bruno');
    $indicar($anderson, '2026-09-10', 'Caio');
    $indicar($anderson, '2026-09-30', 'Davi');
    $indicar($anderson, '2026-08-15');
    $indicar($anderson, '2026-08-20');
    $indicar($gustavo, '2026-09-05', 'Enzo');
    $indicar($bia, '2026-09-06', 'Fábio');
    $indicar($bia, '2026-10-01');

    $mes = app(IndicacoesDoMesQuery::class)->handle(CarbonImmutable::parse('2026-09-01'));

    expect($mes->mes)->toBe('2026-09')
        ->and(array_map(fn (ClienteNoRankingData $c): array => [$c->posicao, $c->nome, $c->indicacoes, $c->pontos, $c->pontosTotais], $mes->ranking))
        ->toBe([[1, 'Anderson', 3, 30, 50], [2, 'Bia', 1, 10, 20], [2, 'Gustavo', 1, 10, 10]])
        ->and(array_map(fn ($i): array => [$i->clienteNome, $i->indicadoNome, $i->data], $mes->indicacoes))
        ->toBe([['Anderson', 'Davi', '2026-09-30'], ['Anderson', 'Caio', '2026-09-10'], ['Bia', 'Fábio', '2026-09-06'], ['Gustavo', 'Enzo', '2026-09-05'], ['Anderson', 'Bruno', '2026-09-02']]);
});

it('devolve o mês vazio quando ninguém indicou', function () {
    Indicacao::factory()->create(['data' => '2026-08-15']);

    $mes = app(IndicacoesDoMesQuery::class)->handle(CarbonImmutable::parse('2026-09-01'));

    expect($mes->ranking)->toBe([])->and($mes->indicacoes)->toBe([]);
});
