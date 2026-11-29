<?php

declare(strict_types=1);

use App\Http\Controllers\Agendar\AgendarController;
use App\Http\Controllers\Agendar\PixDoLinkController;
use Illuminate\Support\Facades\Route;

/*
| Link público de agendamento, sem login. Marcar passa pelo limite "agendar-pelo-link"
| (AppServiceProvider): por IP e por telefone.
*/

Route::get('agendar', [AgendarController::class, 'index'])->name('agendar.index');
// Situação do Pix do horário marcado (a tela "Pague com Pix" consulta de 3 em 3 segundos).
Route::get('agendar/pix/{pagamento}', [PixDoLinkController::class, 'show'])->whereUuid('pagamento')->middleware('throttle:60,1')->name('agendar.pix');
Route::post('agendar', [AgendarController::class, 'store'])->middleware('throttle:agendar-pelo-link')->name('agendar.marcar');
