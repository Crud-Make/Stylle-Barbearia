<?php

declare(strict_types=1);

use App\Http\Controllers\Planos\PlanoAVendaController;
use App\Http\Controllers\Planos\PlanoController;
use App\Http\Controllers\Planos\PrazoDoPlanoController;
use App\Http\Controllers\Planos\VindaDoPlanoController;
use App\Models\Assinatura;
use Illuminate\Support\Facades\Route;

/*
| Aba Planos (pedido do Luan, 08/10): quem é do plano, as vindas de cada um em quadradinhos e os dias
| que faltam. Dono e atendentes veem (AssinaturaPolicy); registrar no plano e marcar a vinda são
| lançamentos no caixa de hoje (CaixaPolicy, lancar, nos Form Requests).
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('planos', [PlanoController::class, 'index'])->name('planos.index')->can('viewAny', Assinatura::class);
    Route::post('planos/caixa/{caixa}', [PlanoController::class, 'store'])->name('planos.store')->whereUuid('caixa');
    // Editar Master, Premium e VIP: só o dono (PlanoPolicy no Form Request).
    Route::post('planos/valores', [PlanoAVendaController::class, 'store'])->name('planos.criar');
    Route::put('planos/valores/{plano}', [PlanoAVendaController::class, 'update'])->name('planos.valores')->whereUuid('plano');
    Route::delete('planos/valores/{plano}', [PlanoAVendaController::class, 'destroy'])->name('planos.apagar')->whereUuid('plano');
    Route::put('planos/{assinatura}/prazo', [PrazoDoPlanoController::class, 'update'])->name('planos.prazo')->whereUuid('assinatura');
    // Lixeira do plano: AssinaturaPolicy (delete) no Form Request; a trava dos caixas na ExcluirPlano.
    Route::delete('planos/{assinatura}', [PlanoController::class, 'destroy'])->name('planos.destroy')->whereUuid('assinatura');
    Route::post('planos/caixa/{caixa}/vinda', [VindaDoPlanoController::class, 'store'])->name('planos.usar')->whereUuid('caixa');
});
