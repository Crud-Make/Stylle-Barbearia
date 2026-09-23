<?php

declare(strict_types=1);

use App\Http\Controllers\Financeiro\FinanceiroController;
use Illuminate\Support\Facades\Route;

/*
| Financeiro do mês (do dia 1 ao último dia) e o fechamento do mês. Ver e fechar: só o dono,
| conferido no Form Request (FechamentoMensalPolicy).
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('financeiro', [FinanceiroController::class, 'index'])->name('financeiro.index');
    Route::post('financeiro/fechamentos', [FinanceiroController::class, 'store'])->name('financeiro.fechar');
});
