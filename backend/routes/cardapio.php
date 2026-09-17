<?php

declare(strict_types=1);

use App\Http\Controllers\Cardapio\CardapioController;
use App\Http\Controllers\Cardapio\EscolhaDeCorteController;
use App\Models\EstiloDeCorte;
use Illuminate\Support\Facades\Route;

/*
| Cardápio de cortes. Ver: equipe ativa. Cadastrar e alterar estilo: só o dono (Form Request).
| Escolher o corte de um horário: quem marca, conferido na AgendamentoPolicy. Nada é apagado.
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('cardapio', [CardapioController::class, 'index'])->name('cardapio.index')->can('viewAny', EstiloDeCorte::class);
    Route::post('cardapio', [CardapioController::class, 'store'])->name('cardapio.store');
    Route::put('cardapio/{estilo}', [CardapioController::class, 'update'])->name('cardapio.update');

    Route::get('agenda/{agendamento}/corte', [EscolhaDeCorteController::class, 'edit'])->name('agenda.corte.edit')->can('escolherCorte', 'agendamento');
    Route::put('agenda/{agendamento}/corte', [EscolhaDeCorteController::class, 'update'])->name('agenda.corte.update');
});
