<?php

declare(strict_types=1);

use App\Actions\Cadastros\SalvarProfissional;
use App\Data\FaixaComissaoData;
use App\Data\RegraComissaoData;
use App\Data\SalvarProfissionalData;
use App\Enums\Papel;
use App\Enums\Periodo;
use App\Models\Profissional;
use App\Models\RegraComissao;
use App\Models\RegraComissaoFaixa;

covers(SalvarProfissional::class);

/**
 * Faixas da regra do profissional como pares [a_partir_de, percentual], em ordem.
 *
 * @return list<array{int, string}>
 */
function faixasDe(Profissional $profissional): array
{
    return RegraComissaoFaixa::query()
        ->where('profissional_id', $profissional->id)
        ->orderBy('a_partir_de')
        ->get()
        ->map(fn (RegraComissaoFaixa $faixa): array => [$faixa->a_partir_de, $faixa->percentual])
        ->all();
}

it('creates a barber with a tiered commission rule', function () {
    $profissional = app(SalvarProfissional::class)->handle(new SalvarProfissionalData(
        nome: 'Eduardo',
        papel: Papel::Barbeiro,
        nivel: 3,
        fazAtendimento: true,
        ativo: true,
        comissao: new RegraComissaoData(Periodo::Mensal, [
            new FaixaComissaoData(aPartirDe: 0, percentual: '50.00'),
            new FaixaComissaoData(aPartirDe: 30, percentual: '60.00'),
        ]),
    ));

    expect($profissional->refresh())
        ->nome->toBe('Eduardo')
        ->papel->toBe(Papel::Barbeiro)
        ->nivel->toBe(3)
        ->faz_atendimento->toBeTrue()
        ->ativo->toBeTrue()
        ->and($profissional->regraComissao?->periodo)->toBe(Periodo::Mensal)
        ->and(faixasDe($profissional))->toBe([[0, '50.00'], [30, '60.00']]);
});

it('creates an owner without a commission rule', function () {
    $profissional = app(SalvarProfissional::class)->handle(new SalvarProfissionalData(
        nome: 'Luan',
        papel: Papel::Dono,
        nivel: null,
        fazAtendimento: true,
        ativo: true,
        comissao: null,
    ));

    expect($profissional->refresh()->nivel)->toBeNull()
        ->and(RegraComissao::query()->count())->toBe(0);
});

it('replaces the tiers of an existing rule instead of merging them', function () {
    $profissional = Profissional::factory()->create();
    RegraComissao::factory()->create(['profissional_id' => $profissional->id, 'periodo' => Periodo::Mensal]);
    RegraComissaoFaixa::factory()->create(['profissional_id' => $profissional->id, 'a_partir_de' => 0, 'percentual' => '50.00']);
    RegraComissaoFaixa::factory()->create(['profissional_id' => $profissional->id, 'a_partir_de' => 30, 'percentual' => '60.00']);

    app(SalvarProfissional::class)->handle(new SalvarProfissionalData(
        nome: 'Neto',
        papel: Papel::Barbeiro,
        nivel: 1,
        fazAtendimento: true,
        ativo: true,
        comissao: new RegraComissaoData(Periodo::Semanal, [new FaixaComissaoData(aPartirDe: 0, percentual: '40.00')]),
    ), $profissional);

    expect($profissional->refresh()->regraComissao?->periodo)->toBe(Periodo::Semanal)
        ->and(faixasDe($profissional))->toBe([[0, '40.00']])
        ->and(RegraComissao::query()->count())->toBe(1);
});

it('removes the commission rule when the professional stops receiving commission', function () {
    $profissional = Profissional::factory()->create();
    RegraComissao::factory()->create(['profissional_id' => $profissional->id]);
    RegraComissaoFaixa::factory()->create(['profissional_id' => $profissional->id]);

    app(SalvarProfissional::class)->handle(new SalvarProfissionalData(
        nome: $profissional->nome,
        papel: Papel::Atendente,
        nivel: null,
        fazAtendimento: false,
        ativo: false,
        comissao: null,
    ), $profissional);

    expect($profissional->refresh())
        ->papel->toBe(Papel::Atendente)
        ->faz_atendimento->toBeFalse()
        ->ativo->toBeFalse()
        ->and(RegraComissao::query()->count())->toBe(0)
        ->and(RegraComissaoFaixa::query()->count())->toBe(0)
        ->and(Profissional::query()->count())->toBe(1);
});
