<?php

declare(strict_types=1);

use App\Http\Controllers\Acesso\EntrarSemSenhaController;
use App\Http\Controllers\Barbeiros\AcertoController;
use App\Http\Controllers\Barbeiros\BarbeiroController;
use App\Http\Controllers\Barbeiros\FotoDoBarbeiroController;
use App\Http\Controllers\Barbeiros\RankingController;
use App\Http\Controllers\Indicacoes\IndicacaoController;
use Illuminate\Support\Facades\Route;

/*
| Barbeiros no mês: cortes, clientes e faturado, e o ranking do mês (barbeiros e indicações de
| clientes, que a equipe registra e o dono apaga pela IndicacaoPolicy). Ver: equipe ativa, conferido no Form Request; o valor
| em R$ segue ProfissionalPolicy::verFaturamento.
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('barbeiros/ranking', [RankingController::class, 'index'])->name('barbeiros.ranking');
    Route::get('barbeiros', [BarbeiroController::class, 'index'])->name('barbeiros.index');
    Route::get('barbeiros/financeiro', [AcertoController::class, 'index'])->name('barbeiros.financeiro');
    Route::post('indicacoes', [IndicacaoController::class, 'store'])->name('indicacoes.store');
    Route::delete('indicacoes/{indicacao}', [IndicacaoController::class, 'destroy'])->name('indicacoes.destroy')->whereUuid('indicacao');
    Route::get('barbeiros/{profissional}', [BarbeiroController::class, 'show'])->name('barbeiros.show')->whereUuid('profissional');
    Route::post('barbeiros/{profissional}/foto', FotoDoBarbeiroController::class)->name('barbeiros.foto')->whereUuid('profissional');
});

// App do barbeiro sem senha: a tela de login vira "Quem é você?" e o toque no nome entra (EntrarSemSenhaRequest).
Route::post('entrar-sem-senha/{profissional}', EntrarSemSenhaController::class)
    ->middleware(['guest', 'throttle:20,1'])->name('acesso-livre.entrar')->whereUuid('profissional');
