<?php

declare(strict_types=1);

use App\Models\Atendimento;
use App\Models\Cliente;
use App\Models\Profissional;
use App\Queries\Cadastros\BarbeirosDoMesQuery;
use Carbon\CarbonImmutable;

covers(BarbeirosDoMesQuery::class);

it('soma cortes, atendimentos com cadastro e faturado por barbeiro, de quem mais faturou para quem menos', function () {
    $eduardo = Profissional::factory()->create(['nome' => 'Eduardo']);
    $neto = Profissional::factory()->create(['nome' => 'Neto']);
    $parado = Profissional::factory()->create(['nome' => 'Parado']);
    $saiu = Profissional::factory()->create(['nome' => 'Saiu', 'ativo' => false]);
    $antigo = Profissional::factory()->create(['nome' => 'Antigo', 'ativo' => false]);
    Profissional::factory()->create(['nome' => 'Recepção', 'faz_atendimento' => false]);
    $rafa = Cliente::factory()->create();
    $atender = fn (Profissional $quem, ?Cliente $cliente, string $valor, string $data = '2026-09-10') => Atendimento::factory()
        ->create(['profissional_id' => $quem->id, 'cliente_id' => $cliente?->id, 'valor' => $valor, 'data' => $data]);

    $atender($eduardo, $rafa, '35.00');
    $atender($eduardo, $rafa, '35.50');
    $atender($eduardo, null, '20.00');
    $atender($neto, $rafa, '100.00');
    $atender($saiu, $rafa, '10.00');
    $atender($antigo, $rafa, '10.00', '2026-08-31');

    $barbeiros = app(BarbeirosDoMesQuery::class)->handle(CarbonImmutable::parse('2026-09-01'));

    expect(collect($barbeiros)->map(fn ($b) => [$b->nome, $b->cortes, $b->comCadastro, $b->faturadoCentavos])->all())->toBe([
        ['Neto', 1, 1, 10000],
        ['Eduardo', 3, 2, 9050],
        ['Saiu', 1, 1, 1000],
        ['Parado', 0, 0, 0],
    ]);
});
