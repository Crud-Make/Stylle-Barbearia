<?php

declare(strict_types=1);

use App\Data\Cadastros\PosicaoNoRankingData;
use App\Models\Atendimento;
use App\Models\Produto;
use App\Models\Profissional;
use App\Models\Servico;
use App\Models\Venda;
use App\Queries\Cadastros\RankingDosBarbeirosQuery;
use Carbon\CarbonImmutable;

covers(RankingDosBarbeirosQuery::class);

/** @param  array<int, PosicaoNoRankingData>  $podio */
function podio(array $podio): array
{
    return array_map(fn (PosicaoNoRankingData $p): array => [$p->posicao, $p->nome, $p->valor], $podio);
}

it('ordena os barbeiros do mês por atendimentos, serviços vendidos e faturado', function () {
    $corte = Servico::factory()->create();
    $barba = Servico::factory()->create();
    $atender = function (Profissional $quem, string $valor, array $servicos, string $data = '2026-09-10') {
        $atendimento = Atendimento::factory()->for($quem)->create(['data' => $data, 'valor' => $valor]);
        $atendimento->servicos()->attach(collect($servicos)->mapWithKeys(fn (Servico $s) => [$s->id => ['preco' => '10.00']])->all());
    };
    $luan = Profissional::factory()->create(['nome' => 'Luan']);
    $eduardo = Profissional::factory()->create(['nome' => 'Eduardo']);
    $kaio = Profissional::factory()->create(['nome' => 'Kaio']);

    $atender($luan, '30.00', [$corte]);
    $atender($luan, '30.00', [$corte]);
    $atender($eduardo, '80.00', [$corte, $barba]);
    $atender($eduardo, '50.00', [$corte, $barba], '2026-08-31');
    $atender($kaio, '15.00', [$corte, $barba]);

    $ranking = app(RankingDosBarbeirosQuery::class)->handle(CarbonImmutable::parse('2026-09-01'));

    expect($ranking->mes)->toBe('2026-09')
        ->and(podio($ranking->atendimentos))->toBe([[1, 'Luan', 2], [2, 'Eduardo', 1], [2, 'Kaio', 1]])
        ->and(podio($ranking->servicos))->toBe([[1, 'Eduardo', 2], [1, 'Kaio', 2], [1, 'Luan', 2]])
        ->and(podio($ranking->faturamento))->toBe([[1, 'Eduardo', 8000], [2, 'Luan', 6000], [3, 'Kaio', 1500]]);
});

it('põe no fim, com zero, quem atende hoje e não atendeu no mês', function () {
    Atendimento::factory()->for(Profissional::factory()->create(['nome' => 'Luan']))->create(['data' => '2026-09-10', 'valor' => '30.00']);
    Profissional::factory()->create(['nome' => 'Ana']);
    Profissional::factory()->inativo()->create(['nome' => 'Jardel']);

    $ranking = app(RankingDosBarbeirosQuery::class)->handle(CarbonImmutable::parse('2026-09-01'));

    expect(podio($ranking->atendimentos))->toBe([[1, 'Luan', 1], [2, 'Ana', 0]])
        ->and(podio($ranking->servicos))->toBe([[1, 'Ana', 0], [1, 'Luan', 0]]);
});

it('esconde o valor em R$ de quem não pode ser visto, sem mudar a posição', function () {
    $luan = Profissional::factory()->create(['nome' => 'Luan']);
    $eduardo = Profissional::factory()->create(['nome' => 'Eduardo']);
    Atendimento::factory()->for($luan)->create(['data' => '2026-09-10', 'valor' => '30.00']);
    Atendimento::factory()->for($eduardo)->create(['data' => '2026-09-10', 'valor' => '20.00']);

    $ranking = app(RankingDosBarbeirosQuery::class)->handle(CarbonImmutable::parse('2026-09-01'))
        ->escondendoFaturamento(fn (string $id): bool => $id === $eduardo->id);

    expect(podio($ranking->faturamento))->toBe([[1, 'Luan', null], [2, 'Eduardo', 2000]])
        ->and(podio($ranking->atendimentos))->toBe([[1, 'Eduardo', 1], [1, 'Luan', 1]]);
});

it('ordena por unidades de produto vendidas no mês, sem contar o expositor', function () {
    $luan = Profissional::factory()->create(['nome' => 'Luan']);
    $eduardo = Profissional::factory()->create(['nome' => 'Eduardo']);
    $pomada = Produto::factory()->create();
    Venda::factory()->for($pomada)->create(['vendedor_id' => $luan->id, 'data' => '2026-09-10', 'quantidade' => 2]);
    Venda::factory()->for($pomada)->create(['vendedor_id' => $eduardo->id, 'data' => '2026-09-11', 'quantidade' => 3]);
    Venda::factory()->for($pomada)->create(['vendedor_id' => $luan->id, 'data' => '2026-08-31', 'quantidade' => 9]);
    Venda::factory()->for(Produto::factory()->expositor())->create(['vendedor_id' => $luan->id, 'data' => '2026-09-12', 'quantidade' => 5]);

    $ranking = app(RankingDosBarbeirosQuery::class)->handle(CarbonImmutable::parse('2026-09-01'));

    expect(podio($ranking->produtos))->toBe([[1, 'Eduardo', 3], [2, 'Luan', 2]]);
});
