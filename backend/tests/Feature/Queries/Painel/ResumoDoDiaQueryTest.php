<?php

declare(strict_types=1);

use App\Data\Painel\FiltroDoPainelData;
use App\Data\Painel\ProgressoDaMetaData;
use App\Data\Painel\ResumoDoDiaData;
use App\Enums\FormaPagamento;
use App\Enums\Papel;
use App\Enums\Periodo;
use App\Models\Atendimento;
use App\Models\Cliente;
use App\Models\HorarioTrabalho;
use App\Models\Meta;
use App\Models\Profissional;
use App\Models\Venda;
use App\Queries\Painel\ResumoDoDiaQuery;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;

covers(ResumoDoDiaQuery::class);

/*
|--------------------------------------------------------------------------
| Painel do dia: a Query de leitura (docs/features/painel-do-dia.md, PD-01 a PD-09)
|--------------------------------------------------------------------------
|
| O dia pedido em quase todos os testes é quarta-feira, 16/09/2026: a semana vai de segunda
| 14 a domingo 20 e o mês de 1 a 30. Dinheiro sempre em centavos (int); valores como 19,90 e
| 2,55 estão aí de propósito, porque (int) (19.90 * 100) dá 1989 em ponto flutuante.
|
*/

/**
 * Executa a Query para o dia (Y-m-d) e, opcionalmente, restrita a um barbeiro.
 */
function resumoDoDia(?string $profissionalId = null, string $dia = '2026-09-16'): ResumoDoDiaData
{
    return app(ResumoDoDiaQuery::class)->handle(new FiltroDoPainelData(
        data: CarbonImmutable::parse($dia),
        profissionalId: $profissionalId,
    ));
}

function barbeiroChamado(string $nome): Profissional
{
    return Profissional::factory()->create(['nome' => $nome, 'papel' => Papel::Barbeiro]);
}

/**
 * @param  array<string, mixed>  $atributos
 */
function atendimentoDe(Profissional $barbeiro, string $data, array $atributos = []): Atendimento
{
    return Atendimento::factory()->for($barbeiro, 'profissional')->create(['data' => $data, ...$atributos]);
}

// PD-01
it('devolve o resumo do dia com contagens, dinheiro em centavos, cartões e lista', function () {
    $eduardo = barbeiroChamado('Eduardo');
    $rikelme = Cliente::factory()->create(['nome' => 'Rikelme']);
    atendimentoDe($eduardo, '2026-09-16', ['cliente_id' => $rikelme->id, 'hora' => '10:30', 'valor' => '45.00', 'caixinha' => '2.55', 'forma_pagamento' => FormaPagamento::Pix]);
    Atendimento::factory()->for($eduardo, 'profissional')->doPlano()->create(['data' => '2026-09-16', 'hora' => '14:00', 'cliente_id' => null]);
    Venda::factory()->for($eduardo, 'vendedor')->create(['data' => '2026-09-16', 'quantidade' => 2, 'valor_total' => '39.80']);
    Venda::factory()->doExpositor()->create(['data' => '2026-09-16', 'quantidade' => 1, 'valor_total' => '19.90']);

    $resumo = resumoDoDia();

    expect($resumo)->toBeInstanceOf(ResumoDoDiaData::class)
        ->data->toBe('2026-09-16');

    expect($resumo->barbearia)
        ->atendimentos->toBe(2)
        ->faturamentoCentavos->toBe(7000)
        ->vendasQuantidade->toBe(2)
        ->vendasCentavos->toBe(3980)
        ->bebidasQuantidade->toBe(1)
        ->bebidasCentavos->toBe(1990)
        ->caixinhaCentavos->toBe(255)
        ->progresso->toBeNull();

    expect($resumo->barbeiros)->toBeArray()->toHaveCount(1)
        ->and($resumo->barbeiros[0])
        ->id->toBe($eduardo->id)
        ->nome->toBe('Eduardo')
        ->atendimentosHoje->toBe(2)
        ->faturamentoHojeCentavos->toBe(7000)
        ->produtosVendidosHoje->toBe(2)
        ->progresso->toBeNull();

    expect($resumo->atendimentos)->toBeArray()->toHaveCount(2)
        ->and($resumo->atendimentos[0])
        ->hora->toBe('10:30')
        ->cliente->toBe('Rikelme')
        ->barbeiro->toBe('Eduardo')
        ->valorCentavos->toBe(4500)
        ->formaPagamento->toBe('pix')
        ->and($resumo->atendimentos[1])
        ->hora->toBe('14:00')
        ->cliente->toBe('Sem cadastro')
        ->barbeiro->toBe('Eduardo')
        ->valorCentavos->toBe(2500)
        ->formaPagamento->toBeNull();
});

// PD-01
it('converte valores quebrados para centavos sem perder um centavo', function () {
    $neto = barbeiroChamado('Neto');
    atendimentoDe($neto, '2026-09-16', ['valor' => '19.90', 'caixinha' => '1.15']);
    Venda::factory()->for($neto, 'vendedor')->create(['data' => '2026-09-16', 'valor_total' => '4.35']);

    $resumo = resumoDoDia();

    expect($resumo->barbearia)
        ->faturamentoCentavos->toBe(1990)
        ->caixinhaCentavos->toBe(115)
        ->vendasCentavos->toBe(435)
        ->and($resumo->barbeiros[0]->faturamentoHojeCentavos)->toBe(1990)
        ->and($resumo->atendimentos[0]->valorCentavos)->toBe(1990);
});

// PD-01
it('deixa a hora nula quando o atendimento não tem hora', function () {
    atendimentoDe(barbeiroChamado('Neto'), '2026-09-16', ['hora' => null]);

    expect(resumoDoDia()->atendimentos[0]->hora)->toBeNull();
});

// PD-02
it('conta só os atendimentos e vendas do dia pedido', function () {
    $neto = barbeiroChamado('Neto');

    foreach (['2026-09-15', '2026-09-16', '2026-09-17'] as $data) {
        atendimentoDe($neto, $data, ['valor' => '40.00', 'caixinha' => '5.00']);
        Venda::factory()->for($neto, 'vendedor')->create(['data' => $data, 'valor_total' => '45.00']);
    }

    $resumo = resumoDoDia();

    expect($resumo->barbearia)
        ->atendimentos->toBe(1)
        ->faturamentoCentavos->toBe(4000)
        ->caixinhaCentavos->toBe(500)
        ->vendasQuantidade->toBe(1)
        ->vendasCentavos->toBe(4500)
        ->and($resumo->atendimentos)->toHaveCount(1)
        ->and($resumo->barbeiros[0])
        ->atendimentosHoje->toBe(1)
        ->faturamentoHojeCentavos->toBe(4000)
        ->produtosVendidosHoje->toBe(1);
});

// PD-03
it('calcula o progresso da meta semanal de segunda até o dia pedido, inclusive', function () {
    $eduardo = barbeiroChamado('Eduardo');
    Meta::factory()->for($eduardo, 'profissional')->create(['periodo' => Periodo::Semanal, 'atendimentos' => 30]);

    // Domingo 13 (semana anterior) e quinta 17 (depois do dia pedido) ficam de fora.
    foreach (['2026-09-13', '2026-09-14', '2026-09-15', '2026-09-16', '2026-09-17'] as $data) {
        atendimentoDe($eduardo, $data);
    }

    $progresso = resumoDoDia()->barbeiros[0]->progresso;

    expect($progresso)->toBeInstanceOf(ProgressoDaMetaData::class)
        ->periodo->toBe('semanal')
        ->inicio->toBe('2026-09-14')
        ->fim->toBe('2026-09-20')
        ->meta->toBe(30)
        ->realizados->toBe(3)
        ->faltam->toBe(27)
        ->diasUteisRestantes->toBe(4) // quarta, quinta, sexta e sábado
        ->metaDeHoje->toBe(7); // teto(27 / 4)
});

// PD-03
it('calcula o progresso da meta mensal da barbearia do dia 1 até o dia pedido, somando todo mundo', function () {
    Meta::factory()->daBarbearia()->create(['periodo' => Periodo::Mensal, 'atendimentos' => 300]);
    $neto = barbeiroChamado('Neto');
    $luan = Profissional::factory()->dono()->create(['nome' => 'Luan']);

    // 31/08 (mês anterior) e 17/09 (depois do dia pedido) ficam de fora.
    foreach (['2026-08-31', '2026-09-01', '2026-09-16', '2026-09-17'] as $data) {
        atendimentoDe($neto, $data);
    }
    atendimentoDe($luan, '2026-09-10');

    $progresso = resumoDoDia()->barbearia->progresso;

    expect($progresso)->toBeInstanceOf(ProgressoDaMetaData::class)
        ->periodo->toBe('mensal')
        ->inicio->toBe('2026-09-01')
        ->fim->toBe('2026-09-30')
        ->meta->toBe(300)
        ->realizados->toBe(3)
        ->faltam->toBe(297)
        ->diasUteisRestantes->toBe(13) // segunda a sábado, de 16 a 30
        ->metaDeHoje->toBe(23); // teto(297 / 13)
});

// PD-04
it('devolve progresso nulo para barbeiro sem meta e para a barbearia sem meta', function () {
    $eduardo = barbeiroChamado('Eduardo');
    barbeiroChamado('Neto');
    Meta::factory()->for($eduardo, 'profissional')->create(['periodo' => Periodo::Mensal, 'atendimentos' => 30]);

    $resumo = resumoDoDia();
    $cartoes = collect($resumo->barbeiros)->keyBy('nome');

    expect($resumo->barbearia->progresso)->toBeNull()
        ->and($cartoes['Neto']->progresso)->toBeNull()
        ->and($cartoes['Eduardo']->progresso)->toBeInstanceOf(ProgressoDaMetaData::class)
        ->and($cartoes['Eduardo']->progresso->meta)->toBe(30);
});

// PD-05
it('conta como dias úteis só os dias com horário de trabalho do barbeiro', function () {
    $neto = barbeiroChamado('Neto');
    Meta::factory()->for($neto, 'profissional')->create(['periodo' => Periodo::Semanal, 'atendimentos' => 10]);
    HorarioTrabalho::factory()->for($neto, 'profissional')->create(['dia_semana' => 3]); // quarta
    HorarioTrabalho::factory()->for($neto, 'profissional')->create(['dia_semana' => 5]); // sexta
    atendimentoDe($neto, '2026-09-14');
    atendimentoDe($neto, '2026-09-16');

    $progresso = resumoDoDia()->barbeiros[0]->progresso;

    expect($progresso)
        ->realizados->toBe(2)
        ->faltam->toBe(8)
        ->diasUteisRestantes->toBe(2) // quarta 16 e sexta 18
        ->metaDeHoje->toBe(4);
});

// PD-05
it('zera a meta de hoje quando a meta já foi batida', function () {
    $eduardo = barbeiroChamado('Eduardo');
    Meta::factory()->for($eduardo, 'profissional')->create(['periodo' => Periodo::Semanal, 'atendimentos' => 5]);

    for ($i = 0; $i < 6; $i++) {
        atendimentoDe($eduardo, '2026-09-16');
    }

    $progresso = resumoDoDia()->barbeiros[0]->progresso;

    expect($progresso)
        ->meta->toBe(5)
        ->realizados->toBe(6)
        ->faltam->toBe(0)
        ->metaDeHoje->toBe(0);
});

// PD-05
it('nunca divide por zero: no último dia útil, ou fora do expediente, restam 1 dia e a meta de hoje é tudo que falta', function (string $dia) {
    $eduardo = barbeiroChamado('Eduardo');
    Meta::factory()->for($eduardo, 'profissional')->create(['periodo' => Periodo::Semanal, 'atendimentos' => 30]);
    atendimentoDe($eduardo, '2026-09-15');

    $progresso = resumoDoDia(dia: $dia)->barbeiros[0]->progresso;

    expect($progresso)
        ->inicio->toBe('2026-09-14')
        ->fim->toBe('2026-09-20')
        ->realizados->toBe(1)
        ->faltam->toBe(29)
        ->diasUteisRestantes->toBe(1)
        ->metaDeHoje->toBe(29);
})->with([
    'sábado, último dia útil da semana' => '2026-09-19',
    'domingo, sem dia útil pela frente' => '2026-09-20',
]);

// PD-06
it('lista só quem atende e está ativo, com o dono que corta, em ordem alfabética', function () {
    barbeiroChamado('Neto');
    barbeiroChamado('Eduardo');
    Profissional::factory()->inativo()->create(['nome' => 'Alan', 'papel' => Papel::Barbeiro]);
    Profissional::factory()->dono()->create(['nome' => 'Luan']);
    Profissional::factory()->dono()->create(['nome' => 'Bia', 'faz_atendimento' => false]);
    Profissional::factory()->atendente()->create(['nome' => 'Ariele']);

    $nomes = array_map(fn ($cartao) => $cartao->nome, resumoDoDia()->barbeiros);

    expect($nomes)->toBe(['Eduardo', 'Luan', 'Neto']);
});

it('mostra a meta semanal do dono que corta no cartão dele', function () {
    $luan = Profissional::factory()->dono()->create(['nome' => 'Luan']);
    Meta::factory()->for($luan, 'profissional')->create(['periodo' => Periodo::Semanal, 'atendimentos' => 55]);

    $cartao = collect(resumoDoDia()->barbeiros)->firstWhere('nome', 'Luan');

    expect($cartao?->progresso?->meta)->toBe(55);
});

// PD-13 (lado da Query: o filtro por barbeiro alimenta a visão do papel barbeiro)
it('restringe ao barbeiro do filtro os cartões e a lista, mantendo o total da barbearia', function () {
    $eduardo = barbeiroChamado('Eduardo');
    $neto = barbeiroChamado('Neto');
    atendimentoDe($eduardo, '2026-09-16', ['hora' => '09:00']);
    atendimentoDe($neto, '2026-09-16', ['hora' => '11:00']);
    Venda::factory()->for($eduardo, 'vendedor')->create(['data' => '2026-09-16']);

    $resumo = resumoDoDia($neto->id);

    expect($resumo->barbeiros)->toHaveCount(1)
        ->and($resumo->barbeiros[0]->id)->toBe($neto->id)
        ->and($resumo->atendimentos)->toHaveCount(1)
        ->and($resumo->atendimentos[0]->barbeiro)->toBe('Neto')
        ->and($resumo->barbearia->atendimentos)->toBe(2);
});

// PD-07
it('faz no máximo 4 consultas SQL com 3 barbeiros, 20 atendimentos e 5 vendas', function () {
    Meta::factory()->daBarbearia()->create(['periodo' => Periodo::Mensal, 'atendimentos' => 300]);
    $barbeiros = [barbeiroChamado('Eduardo'), barbeiroChamado('Kevi'), barbeiroChamado('Neto')];

    foreach ($barbeiros as $barbeiro) {
        Meta::factory()->for($barbeiro, 'profissional')->create(['periodo' => Periodo::Semanal, 'atendimentos' => 30]);
        HorarioTrabalho::factory()->for($barbeiro, 'profissional')->create(['dia_semana' => 3]);
        HorarioTrabalho::factory()->for($barbeiro, 'profissional')->create(['dia_semana' => 6]);
    }

    for ($i = 0; $i < 20; $i++) {
        atendimentoDe($barbeiros[$i % 3], $i < 15 ? '2026-09-16' : '2026-09-14', ['hora' => sprintf('%02d:00', 8 + $i % 10)]);
    }

    for ($i = 0; $i < 5; $i++) {
        Venda::factory()->for($barbeiros[$i % 3], 'vendedor')->create(['data' => '2026-09-16']);
    }

    DB::flushQueryLog();
    DB::enableQueryLog();

    $resumo = resumoDoDia();

    expect($resumo->barbeiros)->toHaveCount(3)
        ->and($resumo->atendimentos)->toHaveCount(15)
        ->and(count(DB::getQueryLog()))->toBeLessThanOrEqual(4);
});

// PD-08
it('não grava nada nem dispara evento da aplicação', function () {
    Meta::factory()->daBarbearia()->create(['periodo' => Periodo::Mensal, 'atendimentos' => 300]);
    $neto = barbeiroChamado('Neto');
    Meta::factory()->for($neto, 'profissional')->create(['periodo' => Periodo::Semanal, 'atendimentos' => 12]);
    atendimentoDe($neto, '2026-09-16');
    Venda::factory()->for($neto, 'vendedor')->create(['data' => '2026-09-16']);

    Event::fake();
    DB::flushQueryLog();
    DB::enableQueryLog();

    resumoDoDia();

    $escritas = array_filter(
        array_column(DB::getQueryLog(), 'query'),
        fn (string $sql): bool => preg_match('/^\s*(insert|update|delete|truncate|alter)\b/i', $sql) === 1,
    );
    $eventosDaAplicacao = array_filter(
        array_keys(Event::dispatchedEvents()),
        fn (string $evento): bool => str_starts_with($evento, 'App\\'),
    );

    expect($escritas)->toBe([])
        ->and($eventosDaAplicacao)->toBe([]);

    $this->assertDatabaseCount('atendimentos', 1);
    $this->assertDatabaseCount('vendas', 1);
    $this->assertDatabaseCount('metas', 2);
    $this->assertDatabaseCount('profissionais', 1);
});

// PD-09
it('serve o resultado do cache por 30 segundos e volta ao banco depois', function () {
    $neto = barbeiroChamado('Neto');
    atendimentoDe($neto, '2026-09-16');

    DB::flushQueryLog();
    DB::enableQueryLog();

    $primeiro = resumoDoDia();
    $consultasDaPrimeira = count(DB::getQueryLog());

    DB::flushQueryLog();
    $segundo = resumoDoDia();

    expect($consultasDaPrimeira)->toBeGreaterThan(0)
        ->and(DB::getQueryLog())->toBe([])
        ->and($segundo)->toEqual($primeiro);

    $this->travel(31)->seconds();
    resumoDoDia();

    expect(DB::getQueryLog())->not->toBe([]);
});

// PD-09
it('não reaproveita o cache de outro dia nem de outro barbeiro', function () {
    $neto = barbeiroChamado('Neto');
    atendimentoDe($neto, '2026-09-16');
    resumoDoDia(); // aquece o cache do dia 16 sem filtro

    DB::flushQueryLog();
    DB::enableQueryLog();
    resumoDoDia($neto->id);
    $consultasDoBarbeiro = count(DB::getQueryLog());

    DB::flushQueryLog();
    resumoDoDia(dia: '2026-09-17');

    expect($consultasDoBarbeiro)->toBeGreaterThan(0)
        ->and(DB::getQueryLog())->not->toBe([]);
});

it('mostra a URL pública da foto no cartão de cada barbeiro, ou null sem foto', function () {
    $disco = discoDeFotosFalso();
    barbeiroChamado('Eduardo')->update(['foto_path' => 'profissionais/eduardo.webp']);
    barbeiroChamado('Neto');

    $barbeiros = resumoDoDia()->barbeiros;

    expect($barbeiros)->toHaveCount(2)
        ->and($barbeiros[0])
        ->nome->toBe('Eduardo')
        ->fotoUrl->toBe($disco->url('profissionais/eduardo.webp'))
        ->and($barbeiros[1])
        ->nome->toBe('Neto')
        ->fotoUrl->toBeNull();
});
