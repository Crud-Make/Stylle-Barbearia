<?php

declare(strict_types=1);

use App\Models\Atendimento;
use App\Models\Cliente;
use App\Models\Profissional;
use App\Queries\Cadastros\CortesDoBarbeiroQuery;
use Carbon\CarbonImmutable;

covers(CortesDoBarbeiroQuery::class);

it('soma os atendimentos do mês por cliente, de quem mais veio para quem menos veio', function () {
    $eduardo = Profissional::factory()->create();
    $rafa = Cliente::factory()->create(['nome' => 'Rafa']);
    $bruno = Cliente::factory()->create(['nome' => 'Bruno']);
    $atender = fn (?Cliente $cliente, string $data, ?Profissional $quem = null) => Atendimento::factory()
        ->create(['profissional_id' => ($quem ?? $eduardo)->id, 'cliente_id' => $cliente?->id, 'data' => $data]);

    $atender($rafa, '2026-09-02');
    $atender($rafa, '2026-09-20');
    $atender($bruno, '2026-09-10');
    $atender(null, '2026-09-11');
    $atender($bruno, '2026-08-31');
    $atender($bruno, '2026-10-01');
    $atender($bruno, '2026-09-12', Profissional::factory()->create());

    $mes = app(CortesDoBarbeiroQuery::class)->handle($eduardo, CarbonImmutable::parse('2026-09-01'));

    expect($mes)
        ->mes->toBe('2026-09')
        ->cortes->toBe(4)
        ->semCadastro->toBe(1)
        ->and(collect($mes->clientes)->map(fn ($c) => [$c->nome, $c->vezes, $c->ultimaVisita])->all())
        ->toBe([['Rafa', 2, '2026-09-20'], ['Bruno', 1, '2026-09-10']]);
});

it('devolve o mês vazio quando o barbeiro não atendeu ninguém', function () {
    $mes = app(CortesDoBarbeiroQuery::class)->handle(Profissional::factory()->create(), CarbonImmutable::parse('2026-09-01'));

    expect($mes)->cortes->toBe(0)->semCadastro->toBe(0)->clientes->toBe([]);
});
