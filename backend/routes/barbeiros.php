<?php

declare(strict_types=1);

use App\Http\Controllers\Barbeiros\BarbeiroController;
use App\Http\Controllers\Barbeiros\RankingController;
use Illuminate\Support\Facades\Route;

/*
| Barbeiros no mês: cortes, clientes e faturado, e o ranking do mês. Ver: equipe ativa, conferido no Form Request; o valor
| em R$ segue ProfissionalPolicy::verFaturamento.
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('barbeiros/ranking', [RankingController::class, 'index'])->name('barbeiros.ranking');
    Route::get('barbeiros', [BarbeiroController::class, 'index'])->name('barbeiros.index');
    Route::get('barbeiros/{profissional}', [BarbeiroController::class, 'show'])->name('barbeiros.show')->whereUuid('profissional');
});
