<?php

declare(strict_types=1);

use App\Http\Controllers\Financeiro\FinanceiroController;
use App\Http\Middleware\SenhaDoFinanceiro;
use Illuminate\Support\Facades\Route;

/*
| Financeiro do mês (do dia 1 ao último dia) e o fechamento do mês. Ver e fechar: só o dono,
| conferido no Form Request (FechamentoMensalPolicy), e com a senha do login pedida toda vez que
| se entra no Financeiro (SenhaDoFinanceiro; docs/negocio.md, 27/09).
*/

Route::middleware(['auth', 'verified', SenhaDoFinanceiro::class])->group(function () {
    Route::get('financeiro', [FinanceiroController::class, 'index'])->name('financeiro.index');
    Route::post('financeiro/fechamentos', [FinanceiroController::class, 'store'])->name('financeiro.fechar');
});
