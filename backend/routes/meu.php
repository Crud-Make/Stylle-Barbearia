<?php

declare(strict_types=1);

use App\Http\Controllers\MeuPainel\MeuPainelController;
use Illuminate\Support\Facades\Route;

/*
| Meu painel (app do barbeiro): só leitura, só o próprio. Quem pode: ProfissionalPolicy::verMeuPainel,
| conferido no Form Request. No segundo projeto da Vercel (APP_AREA=barbeiro) é a única tela.
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('meu', [MeuPainelController::class, 'index'])->name('meu.painel');
});
