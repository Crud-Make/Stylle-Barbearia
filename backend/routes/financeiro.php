<?php

declare(strict_types=1);

use App\Http\Controllers\Financeiro\FinanceiroController;
use App\Http\Controllers\Financeiro\SenhaDoFinanceiroController;
use App\Http\Middleware\SenhaDoFinanceiro;
use Illuminate\Support\Facades\Route;

/*
| Financeiro do mês (do dia 1 ao último dia) e o fechamento do mês. Ver e fechar: só o dono,
| conferido no Form Request (FechamentoMensalPolicy), e com a senha própria do Financeiro pedida
| toda vez que se entra nele (SenhaDoFinanceiro; docs/negocio.md, 27/09 e 28/09). A tela e a entrada
| da senha ficam fora da senha; trocar a senha, dentro.
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('financeiro/senha', [SenhaDoFinanceiroController::class, 'create'])->name('financeiro.senha');
    Route::post('financeiro/senha', [SenhaDoFinanceiroController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('financeiro.senha.entrar');
});

Route::middleware(['auth', 'verified', SenhaDoFinanceiro::class])->group(function () {
    Route::get('financeiro', [FinanceiroController::class, 'index'])->name('financeiro.index');
    Route::post('financeiro/fechamentos', [FinanceiroController::class, 'store'])->name('financeiro.fechar');
    Route::put('financeiro/senha', [SenhaDoFinanceiroController::class, 'update'])->name('financeiro.senha.trocar');
});
