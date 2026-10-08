<?php

declare(strict_types=1);

use App\Http\Controllers\Barbeiros\BarbeiroController;
use App\Http\Controllers\Barbeiros\FotoDoBarbeiroController;
use Illuminate\Support\Facades\Route;

/*
| Barbeiros no mês: cortes, clientes e faturado. Ver: equipe ativa, conferido no Form Request; o valor
| em R$ segue ProfissionalPolicy::verFaturamento; a foto, ProfissionalPolicy::trocarFoto.
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('barbeiros', [BarbeiroController::class, 'index'])->name('barbeiros.index');
    Route::get('barbeiros/{profissional}', [BarbeiroController::class, 'show'])->name('barbeiros.show')->whereUuid('profissional');
    Route::post('barbeiros/{profissional}/foto', FotoDoBarbeiroController::class)->name('barbeiros.foto')->whereUuid('profissional');
});
