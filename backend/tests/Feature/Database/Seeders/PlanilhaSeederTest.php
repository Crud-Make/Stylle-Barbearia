<?php

declare(strict_types=1);

use Database\Seeders\PlanilhaSeeder;
use Illuminate\Support\Facades\DB;

it('loads the spreadsheet with the same totals its formulas compute', function () {
    $this->seed(PlanilhaSeeder::class);

    expect(DB::table('atendimentos')->count())->toBe(29)
        ->and(DB::table('atendimentos')->sum('valor'))->toBe('1140.00')
        ->and(DB::table('vendas')->sum('valor_total'))->toBe('439.00')
        ->and(DB::table('clientes')->count())->toBe(47);
});

it('feeds the report views with the spreadsheet commissions and debts', function () {
    $this->seed(PlanilhaSeeder::class);

    $comissoes = DB::table('v_comissoes')
        ->where('periodo_inicio', '2026-09-07')
        ->orderBy('nome')
        ->pluck('comissao_servicos', 'nome');
    $fiados = DB::table('v_fiados_abertos');

    expect($comissoes->all())->toBe(['Eduardo' => '125.00', 'Luan' => '0.00', 'Neto' => '36.00']);
    expect($fiados->count())->toBe(9)
        ->and($fiados->sum('total'))->toBe('485.00');
});
