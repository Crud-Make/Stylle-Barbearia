<?php

declare(strict_types=1);

use App\Http\Controllers\Financeiro\FinanceiroController;
use Illuminate\Auth\Middleware\RequirePassword;
use Illuminate\Support\Facades\Route;

/*
| Financeiro do mês (do dia 1 ao último dia) e o fechamento do mês. Ver e fechar: só o dono,
| conferido no Form Request (FechamentoMensalPolicy), e com a senha do login confirmada há no
| máximo 15 minutos (docs/negocio.md, 27/09).
*/

Route::middleware(['auth', 'verified', RequirePassword::using(null, 900)])->group(function () {
    Route::get('financeiro', [FinanceiroController::class, 'index'])->name('financeiro.index');
    Route::post('financeiro/fechamentos', [FinanceiroController::class, 'store'])->name('financeiro.fechar');
});
