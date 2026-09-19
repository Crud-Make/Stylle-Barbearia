<?php

declare(strict_types=1);

use App\Http\Controllers\Barbeiros\BarbeiroController;
use Illuminate\Support\Facades\Route;

/*
| Barbeiros no mês: cortes, clientes e faturado. Ver: equipe ativa, conferido no Form Request; o valor
| em R$ segue ProfissionalPolicy::verFaturamento.
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('barbeiros', [BarbeiroController::class, 'index'])->name('barbeiros.index');
    Route::get('barbeiros/{profissional}', [BarbeiroController::class, 'show'])->name('barbeiros.show')->whereUuid('profissional');
});
